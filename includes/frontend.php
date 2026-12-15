<?php
/**
 * Front-end: Consent Mode v2 predefinito, banner, blocco degli script di terzi.
 */

defined( 'ABSPATH' ) || exit;

/* 1. Se il banner è attivo, CookieYes (se ancora installato) non stampa niente. */
add_action( 'template_redirect', 'consensus_remove_cookieyes', 1 );
function consensus_remove_cookieyes() {
	if ( ! consensus_active() || ! consensus_get( 'remove_cookieyes' ) ) {
		return;
	}
	global $wp_filter;
	foreach ( array( 'wp_head', 'wp_footer', 'wp_body_open', 'wp_enqueue_scripts', 'wp_print_scripts', 'script_loader_tag', 'wp_inline_script_attributes' ) as $hook ) {
		if ( empty( $wp_filter[ $hook ] ) ) {
			continue;
		}
		foreach ( $wp_filter[ $hook ]->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $cb ) {
				$fn = $cb['function'];
				if ( is_array( $fn ) && is_object( $fn[0] ) && 0 === strpos( get_class( $fn[0] ), 'CookieYes\\' ) ) {
					remove_filter( $hook, $fn, $priority );
				}
			}
		}
	}
}

/* 2. <head>: consenso predefinito negato, prima di GTM e di qualsiasi tag Google. */
add_action( 'wp_head', 'consensus_head', -100 );
function consensus_head() {
	if ( ! consensus_active() ) {
		return;
	}
	$lang = consensus_lang();
	$s    = consensus_settings();
	$ac   = array( 'analytics' => array(), 'marketing' => array() );
	foreach ( consensus_pairs( $s['autoclear'], true ) as $p ) {
		if ( isset( $ac[ $p[0] ] ) ) {
			$ac[ $p[0] ][] = $p[1];
		}
	}
	$cfg = array(
		'lang'             => $lang,
		'revision'         => (int) $s['revision'],
		'cookieName'       => $s['cookie_name'],
		'cookieDays'       => (int) $s['cookie_days'],
		'dlPrefix'         => $s['dl_prefix'],
		'layout'           => $s['layout'],
		'position'         => $s['position'],
		'blockInteraction' => (bool) $s['block_interaction'],
		'showReopen'       => (bool) $s['show_reopen'],
		'autoClear'        => $ac,
		'logUrl'           => esc_url_raw( rest_url( 'consensus/v1/log' ) ),
		'texts'            => consensus_texts( $lang ),
	);
	$c    = $s['colors'];
	$vars = '--consensus-bg:' . $c['bg'] . ';--consensus-ink:' . $c['ink'] . ';--consensus-accent:' . $c['accent'] . ';--consensus-on-accent:' . $c['on_accent'] . ';';
	if ( '' !== $s['font'] ) {
		$vars .= '--consensus-font:' . $s['font'] . ';';
	}
	?>
<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" data-consensus="1">
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'denied',functionality_storage:'denied',personalization_storage:'denied',security_storage:'granted',wait_for_update:500});
gtag('set','url_passthrough',true);gtag('set','ads_data_redaction',true);
<?php if ( '' !== $s['gtm_id'] ) : ?>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?php echo wp_json_encode( $s['gtm_id'] ); ?>);
<?php endif; ?>
window.consensusConfig=<?php echo wp_json_encode( $cfg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ); ?>;
</script>
<link rel="stylesheet" id="consensus-lib-css" href="<?php echo esc_url( CONSENSUS_URL . 'assets/cookieconsent.css?ver=' . CONSENSUS_CC_VERSION ); ?>" data-no-optimize="1">
<link rel="stylesheet" id="consensus-css" href="<?php echo esc_url( CONSENSUS_URL . 'assets/consensus.css?ver=' . CONSENSUS_VERSION ); ?>" data-no-optimize="1">
<style id="consensus-site-css">#cc-main,#consensus-reopen{<?php echo $vars; // phpcs:ignore WordPress.Security.EscapeOutput -- valori ripuliti in consensus_sanitize_settings ?>}
<?php echo $s['custom_css']; // phpcs:ignore WordPress.Security.EscapeOutput -- ripulito in consensus_sanitize_settings ?></style>
<script src="<?php echo esc_url( CONSENSUS_URL . 'assets/cookieconsent.umd.js?ver=' . CONSENSUS_CC_VERSION ); ?>" data-no-optimize="1" data-no-defer="1" data-cfasync="false"></script>
<script src="<?php echo esc_url( CONSENSUS_URL . 'assets/consensus.js?ver=' . CONSENSUS_VERSION ); ?>" data-no-optimize="1" data-no-defer="1" data-cfasync="false" defer></script>
	<?php
}

/* 3. Script registrati con wp_enqueue: partono solo con il consenso della loro categoria. */
add_filter( 'script_loader_tag', 'consensus_gate_scripts', 99, 3 );
function consensus_gate_scripts( $tag, $handle, $src ) {
	if ( ! consensus_active() ) {
		return $tag;
	}
	static $gated = null;
	if ( null === $gated ) {
		$gated = array();
		foreach ( consensus_pairs( consensus_get( 'gated_handles' ) ) as $p ) {
			if ( in_array( $p[1], array( 'analytics', 'marketing' ), true ) ) {
				$gated[ $p[0] ] = $p[1];
			}
		}
	}
	if ( ! isset( $gated[ $handle ] ) ) {
		return $tag;
	}
	// Solo il tag con src: gli inline before/after definiscono solo parametri.
	return preg_replace(
		'#<script(?![^>]*\btype=)([^>]*\bsrc=)#',
		'<script type="text/plain" data-category="' . $gated[ $handle ] . '" data-no-optimize="1" data-no-defer="1"$1',
		$tag
	);
}

/* 4. Script scritti a mano nell'HTML (pixel nelle opzioni del tema, plugin che non usano wp_enqueue). */
add_action( 'template_redirect', 'consensus_start_buffer', 0 );
function consensus_start_buffer() {
	if ( ! consensus_active() || is_feed() ) {
		return;
	}
	if ( ! consensus_html_rules() && ! consensus_get( 'strip_fb_noscript' ) ) {
		return;
	}
	ob_start( 'consensus_filter_html' );
}

function consensus_html_rules() {
	static $rules = null;
	if ( null === $rules ) {
		$rules = array();
		foreach ( consensus_pairs( consensus_get( 'html_rules' ) ) as $p ) {
			if ( in_array( $p[1], array( 'analytics', 'marketing' ), true ) && false !== @preg_match( $p[0], '' ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
				$rules[ $p[0] ] = $p[1];
			}
		}
	}
	return $rules;
}

function consensus_filter_html( $html ) {
	if ( false === stripos( $html, '<html' ) ) {
		return $html; // frammenti AJAX, JSON, ecc.
	}
	$original = $html;
	$rules    = consensus_html_rules();
	if ( $rules ) {
		$html = preg_replace_callback(
			'#<script\b([^>]*)>(.*?)</script>#is',
			function ( $m ) use ( $rules ) {
				$attrs = $m[1];
				$body  = $m[2];
				if ( false !== stripos( $attrs, 'data-category=' ) || false !== stripos( $attrs, 'data-consensus=' ) || preg_match( '#type=["\'](?!text/javascript|application/javascript|module)#i', $attrs ) ) {
					return $m[0]; // già gestito, nostro, o non è JavaScript (JSON, template...)
				}
				foreach ( $rules as $pattern => $cat ) {
					if ( preg_match( $pattern, $attrs ) || preg_match( $pattern, $body ) ) {
						$attrs = preg_replace( '#\stype=["\'][^"\']*["\']#i', '', $attrs );
						return '<script type="text/plain" data-category="' . $cat . '" data-no-optimize="1" data-no-defer="1"' . $attrs . '>' . $body . '</script>';
					}
				}
				return $m[0];
			},
			$html
		);
		if ( null === $html ) {
			// Errore PCRE (es. limite di backtracking): mai una pagina bianca.
			error_log( 'consensus: preg error ' . preg_last_error() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			return $original;
		}
	}
	if ( consensus_get( 'strip_fb_noscript' ) ) {
		// Pixel Meta per browser senza JavaScript: non si può condizionare, si toglie.
		$clean = preg_replace( '#<noscript>\s*<img[^>]+facebook\.com/tr[^>]*>\s*</noscript>#is', '', $html );
		$html  = null === $clean ? $html : $clean;
	}
	return $html;
}

/* 5. LiteSpeed Cache: non combinare né rinviare i nostri script e quelli controllati. */
add_filter( 'litespeed_optimize_js_excludes', 'consensus_ls_excludes' );
add_filter( 'litespeed_optm_js_defer_exc', 'consensus_ls_excludes' );
function consensus_ls_excludes( $list ) {
	if ( ! is_array( $list ) ) {
		$list = array();
	}
	return array_merge( $list, (array) apply_filters( 'consensus_litespeed_excludes', array() ), array( 'consensus', 'consensusConfig', 'cookieconsent', 'data-category', 'sourcebuster', 'order-attribution', 'fbevents', 'fbq(', 'window.Brevo', 'sdk-loader', 'WonderPush', 'wonderpush' ) );
}

/* 6. Link per riaprire le preferenze: [consensus_cookies] (più eventuali nomi extra dalle impostazioni). */
add_action( 'init', 'consensus_register_shortcodes' );
function consensus_register_shortcodes() {
	$names = array_merge( array( 'consensus_cookies' ), array_filter( explode( ',', (string) consensus_get( 'shortcodes' ) ) ) );
	foreach ( array_unique( $names ) as $name ) {
		add_shortcode( $name, 'consensus_shortcode' );
	}
}
function consensus_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'text' => '' ), $atts );
	$label = '' !== $atts['text'] ? $atts['text'] : consensus_texts( consensus_lang() )['link'];
	return '<a href="#" data-cc="show-preferencesModal">' . esc_html( $label ) . '</a>';
}
