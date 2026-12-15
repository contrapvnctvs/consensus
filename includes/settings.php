<?php
/**
 * Impostazioni per sito. Tutto ciò che cambia da un cliente all'altro sta
 * nell'opzione consensus_settings, mai nel codice: gli aggiornamenti non la toccano.
 */

defined( 'ABSPATH' ) || exit;

/** Lingue per cui esistono testi predefiniti. */
function consensus_known_languages() {
	return array(
		'it' => 'Italiano',
		'en' => 'English',
		'es' => 'Español',
		'ca' => 'Català',
		'fr' => 'Français',
		'pt' => 'Português',
	);
}

function consensus_defaults() {
	return array(
		'mode'              => 'off',            // off | test (solo amministratori) | live
		'revision'          => 1,                // alzarla quando cambiano categorie o finalità: richiede di nuovo il consenso
		'languages'         => array( 'it' ),
		'default_lang'      => 'it',
		'texts'             => array(),          // [lang][chiave] => testo che sostituisce il predefinito
		'urls'              => array(),          // [lang] => array( 'cookies' => url, 'privacy' => url )
		'cookie_name'       => 'consensus',
		'cookie_days'       => 182,
		'dl_prefix'         => 'consensus',    // evento dataLayer: {prefix}_update, variabili {prefix}_analytics / _marketing
		'layout'            => 'box',            // box | cloud | bar
		'position'          => 'middle center',
		'block_interaction' => true,
		'show_reopen'       => false,
		'colors'            => array(
			'bg'     => 'oklch(99% 0.003 260)',
			'ink'    => 'oklch(22% 0.01 260)',
			'accent' => 'oklch(55% 0.15 255)',
			'on_accent' => 'oklch(99% 0 0)',
		),
		'font'              => '',
		'gtm_id'            => '',               // GTM-XXXX: se impostato, Consensus carica GTM subito dopo il consenso predefinito
		'custom_css'        => '',
		'remove_cookieyes'  => true,
		// Script caricati con wp_enqueue: handle | categoria
		'gated_handles'     => "sourcebuster-js | analytics\nwc-order-attribution | analytics",
		// Script scritti a mano nell'HTML: espressione regolare | categoria
		'html_rules'        => "#connect\\.facebook\\.net|fbevents\\.js|\\bfbq\\(# | marketing",
		// Cookie da cancellare quando si ritira il consenso: categoria | nome o /regex/
		'autoclear'         => "analytics | /^_ga/\nanalytics | /^sbjs_/\nmarketing | /^_gcl/\nmarketing | _fbp",
		'strip_fb_noscript' => true,
		'shortcodes'        => '',               // nomi extra per lo shortcode del link "Cookie", separati da virgola
		'stats_cap'         => 'manage_options',
		'notes'             => '',               // AAAA-MM-GG | cosa è cambiato nel banner (compare nelle statistiche)
	);
}

function consensus_settings( $refresh = false ) {
	static $cache = null;
	if ( null === $cache || $refresh ) {
		$saved = get_option( 'consensus_settings', array() );
		$cache = array_replace( consensus_defaults(), is_array( $saved ) ? $saved : array() );
		$cache['colors'] = array_replace( consensus_defaults()['colors'], (array) $cache['colors'] );
	}
	return $cache;
}

/* Se l'opzione cambia durante la richiesta (salvataggio, importazione) si rilegge. */
add_action( 'add_option_consensus_settings', function () {
	consensus_settings( true );
} );
add_action( 'update_option_consensus_settings', function () {
	consensus_settings( true );
} );

function consensus_get( $key ) {
	$s = consensus_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : null;
}

/** Pulisce un array di impostazioni (dal modulo o da un JSON importato). */
function consensus_sanitize_settings( $in ) {
	$d   = consensus_defaults();
	$out = array();

	$out['mode']         = in_array( $in['mode'] ?? '', array( 'off', 'test', 'live' ), true ) ? $in['mode'] : 'off';
	$out['revision']     = max( 1, absint( $in['revision'] ?? 1 ) );
	$langs               = array_values( array_intersect( array_map( 'strval', (array) ( $in['languages'] ?? array() ) ), array_keys( consensus_known_languages() ) ) );
	$out['languages']    = $langs ? $langs : $d['languages'];
	$out['default_lang'] = in_array( $in['default_lang'] ?? '', $out['languages'], true ) ? $in['default_lang'] : $out['languages'][0];

	$out['texts'] = array();
	foreach ( (array) ( $in['texts'] ?? array() ) as $lang => $keys ) {
		if ( ! isset( consensus_known_languages()[ $lang ] ) ) {
			continue;
		}
		foreach ( (array) $keys as $k => $v ) {
			$v = trim( (string) $v );
			if ( '' !== $v && isset( consensus_text_keys()[ $k ] ) ) {
				$out['texts'][ $lang ][ $k ] = wp_kses( $v, consensus_allowed_html() );
			}
		}
	}
	$out['urls'] = array();
	foreach ( (array) ( $in['urls'] ?? array() ) as $lang => $u ) {
		if ( isset( consensus_known_languages()[ $lang ] ) ) {
			$out['urls'][ $lang ] = array(
				'cookies' => esc_url_raw( trim( (string) ( $u['cookies'] ?? '' ) ) ),
				'privacy' => esc_url_raw( trim( (string) ( $u['privacy'] ?? '' ) ) ),
			);
		}
	}

	$out['cookie_name']       = preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) ( $in['cookie_name'] ?? '' ) ) ?: $d['cookie_name'];
	$out['cookie_days']       = min( 395, max( 1, absint( $in['cookie_days'] ?? $d['cookie_days'] ) ) );
	$out['dl_prefix']         = preg_replace( '/[^a-zA-Z0-9_]/', '', (string) ( $in['dl_prefix'] ?? '' ) ) ?: $d['dl_prefix'];
	$out['layout']            = in_array( $in['layout'] ?? '', array( 'box', 'cloud', 'bar' ), true ) ? $in['layout'] : $d['layout'];
	$out['position']          = preg_match( '/^(top|middle|bottom)( (left|center|right))?$/', (string) ( $in['position'] ?? '' ) ) ? $in['position'] : $d['position'];
	$out['block_interaction'] = ! empty( $in['block_interaction'] );
	$out['show_reopen']       = ! empty( $in['show_reopen'] );
	$out['remove_cookieyes']  = ! empty( $in['remove_cookieyes'] );
	$out['strip_fb_noscript'] = ! empty( $in['strip_fb_noscript'] );

	$out['colors'] = array();
	foreach ( $d['colors'] as $k => $def ) {
		$v                    = trim( (string) ( $in['colors'][ $k ] ?? '' ) );
		$out['colors'][ $k ] = ( '' !== $v && ! preg_match( '/[;{}<>]/', $v ) ) ? $v : $def;
	}
	$out['gtm_id'] = preg_match( '/^GTM-[A-Z0-9]{4,12}$/', strtoupper( trim( (string) ( $in['gtm_id'] ?? '' ) ) ) ) ? strtoupper( trim( (string) $in['gtm_id'] ) ) : '';
	$font        = trim( (string) ( $in['font'] ?? '' ) );
	$out['font'] = preg_match( '/[;{}<>]/', $font ) ? '' : $font;
	// CSS: si toglie ogni "</", così non può chiudere lo <style> in cui viene stampato.
	$out['custom_css'] = str_replace( '</', '', str_replace( "\r", '', (string) ( $in['custom_css'] ?? '' ) ) );

	foreach ( array( 'gated_handles', 'html_rules', 'autoclear', 'notes' ) as $k ) {
		$out[ $k ] = trim( str_replace( "\r", '', (string) ( $in[ $k ] ?? '' ) ) );
	}
	$out['shortcodes'] = implode( ',', array_filter( array_map( 'sanitize_key', explode( ',', (string) ( $in['shortcodes'] ?? '' ) ) ) ) );
	$cap               = sanitize_key( (string) ( $in['stats_cap'] ?? '' ) );
	$out['stats_cap']  = $cap ? $cap : $d['stats_cap'];

	return $out;
}

function consensus_allowed_html() {
	return array(
		'a'      => array( 'href' => true, 'target' => true, 'rel' => true, 'data-cc' => true ),
		'strong' => array(),
		'em'     => array(),
		'br'     => array(),
	);
}

/** Righe "a | b" -> coppie. Si divide sull'ultima "|" (le regex a sinistra possono contenerne), o sulla prima se $split_first. Le righe che iniziano con "// " sono commenti. */
function consensus_pairs( $text, $split_first = false ) {
	$out = array();
	foreach ( preg_split( '/\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || 0 === strpos( $line, '// ' ) ) {
			continue;
		}
		$pos = $split_first ? strpos( $line, '|' ) : strrpos( $line, '|' );
		if ( false === $pos ) {
			continue;
		}
		$a = trim( substr( $line, 0, $pos ) );
		$b = trim( substr( $line, $pos + 1 ) );
		if ( '' !== $a && '' !== $b ) {
			$out[] = array( $a, $b );
		}
	}
	return $out;
}

function consensus_categories() {
	return array( 'necessary', 'analytics', 'marketing' );
}

/** Modalità: 'off', 'test' (solo chi può gestire le opzioni), 'live'. */
function consensus_mode() {
	return consensus_get( 'mode' );
}

/** Banner attivo in questa richiesta di front-end? */
function consensus_active() {
	static $active = null;
	if ( null !== $active ) {
		return $active;
	}
	if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return $active = false;
	}
	if ( isset( $_GET['elementor-preview'] ) || isset( $GLOBALS['wp_customize'] ) || isset( $_GET['fl_builder'] ) || isset( $_GET['et_fb'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return $active = false;
	}
	$mode = consensus_mode();
	if ( 'live' === $mode ) {
		$active = true;
	} elseif ( 'test' === $mode ) {
		$active = is_user_logged_in() && current_user_can( 'manage_options' );
	} else {
		$active = false;
	}
	return $active = (bool) apply_filters( 'consensus_active', $active );
}

/** Lingua corrente (WPML, Polylang o lingua del sito), ridotta alle lingue attive. */
function consensus_lang() {
	$langs = consensus_get( 'languages' );
	$lang  = apply_filters( 'wpml_current_language', null );
	if ( ! is_string( $lang ) && function_exists( 'pll_current_language' ) ) {
		$lang = pll_current_language( 'slug' );
	}
	if ( ! is_string( $lang ) || '' === $lang ) {
		$lang = determine_locale();
	}
	$lang = strtolower( substr( (string) $lang, 0, 2 ) );
	return in_array( $lang, $langs, true ) ? $lang : consensus_get( 'default_lang' );
}
