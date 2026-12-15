<?php
/**
 * Impostazioni › Consensus. Pagina per chi gestisce il sito (manage_options).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_options_page( 'Consensus', 'Consensus', 'manage_options', 'consensus', 'consensus_settings_page' );
} );

add_filter( 'plugin_action_links_' . plugin_basename( CONSENSUS_FILE ), function ( $links ) {
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'options-general.php?page=consensus' ) ) . '">Impostazioni</a>',
		'<a href="' . esc_url( admin_url( 'tools.php?page=consensus-stats' ) ) . '">' . esc_html( consensus_t( 'menu' ) ) . '</a>'
	);
	return $links;
} );

/* Avviso in bacheca finché il banner è in prova. */
add_action( 'admin_notices', function () {
	if ( 'test' === consensus_mode() && current_user_can( 'manage_options' ) ) {
		echo '<div class="notice notice-warning"><p><strong>Consensus è in modalità test:</strong> il banner lo vedono solo gli amministratori. <a href="' . esc_url( admin_url( 'options-general.php?page=consensus' ) ) . '">Impostazioni</a></p></div>';
	}
} );

add_action( 'admin_post_consensus_save', 'consensus_handle_save' );
function consensus_handle_save() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Permesso negato.' );
	}
	check_admin_referer( 'consensus_save' );
	$back = admin_url( 'options-general.php?page=consensus' );
	$what = isset( $_POST['consensus_action'] ) ? sanitize_key( $_POST['consensus_action'] ) : 'save';

	if ( 'import_json' === $what ) {
		$json = json_decode( wp_unslash( (string) ( $_POST['consensus_json'] ?? '' ) ), true ); // phpcs:ignore WordPress.Security.ValidationSanitization
		if ( ! is_array( $json ) ) {
			wp_safe_redirect( add_query_arg( 'consensus_msg', 'json_error', $back ) );
			exit;
		}
		// La modalità non si importa mai: si attiva a mano dopo aver controllato.
		$json['mode'] = consensus_mode();
		update_option( 'consensus_settings', consensus_sanitize_settings( array_replace( consensus_settings(), $json ) ), true );
		wp_safe_redirect( add_query_arg( 'consensus_msg', 'imported', $back ) );
		exit;
	}

	if ( 'import_log' === $what ) {
		$table = sanitize_text_field( wp_unslash( (string) ( $_POST['consensus_legacy'] ?? '' ) ) );
		$n     = consensus_import_legacy( $table );
		wp_safe_redirect( add_query_arg( array( 'consensus_msg' => 'log', 'n' => $n ), $back ) );
		exit;
	}

	$in = wp_unslash( (array) ( $_POST['consensus'] ?? array() ) ); // phpcs:ignore WordPress.Security.ValidationSanitization -- ripulito sotto
	foreach ( array( 'block_interaction', 'show_reopen', 'remove_cookieyes', 'strip_fb_noscript' ) as $flag ) {
		$in[ $flag ] = ! empty( $in[ $flag ] );
	}
	// Testi e URL delle lingue non attive (non presenti nel modulo) restano salvati.
	$old         = consensus_settings();
	$in['texts'] = array_replace( (array) $old['texts'], (array) ( $in['texts'] ?? array() ) );
	$in['urls']  = array_replace( (array) $old['urls'], (array) ( $in['urls'] ?? array() ) );
	update_option( 'consensus_settings', consensus_sanitize_settings( $in ), true );
	do_action( 'consensus_settings_saved' );
	wp_safe_redirect( add_query_arg( 'consensus_msg', 'saved', $back ) );
	exit;
}

/* Dopo il salvataggio si svuotano le cache di pagina più comuni. */
add_action( 'consensus_settings_saved', function () {
	do_action( 'litespeed_purge_all' );
	if ( function_exists( 'rocket_clean_domain' ) ) {
		rocket_clean_domain();
	}
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) {
		sg_cachepress_purge_cache();
	}
	if ( class_exists( 'WP_Optimize' ) && function_exists( 'WP_Optimize' ) ) {
		do_action( 'wpo_cache_flush' );
	}
	if ( function_exists( 'w3tc_flush_all' ) ) {
		w3tc_flush_all();
	}
	wp_cache_flush();
} );

function consensus_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s      = consensus_settings();
	$langs  = consensus_known_languages();
	$keys   = consensus_text_keys();
	$defs   = consensus_default_texts();
	$msg    = isset( $_GET['consensus_msg'] ) ? sanitize_key( $_GET['consensus_msg'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$export = $s;
	unset( $export['mode'] );
	$legacy = consensus_legacy_tables();
	$field  = function ( $name ) {
		return 'consensus[' . $name . ']';
	};
	?>
	<div class="wrap consensus-admin">
		<style>
			.consensus-admin .card{max-width:980px}
			.consensus-admin textarea.code{width:100%;font-family:ui-monospace,Menlo,monospace;font-size:12px}
			.consensus-admin .consensus-texts td{padding:4px 8px}
			.consensus-admin .consensus-texts input,.consensus-admin .consensus-texts textarea{width:100%}
			.consensus-admin .consensus-texts th{width:220px;font-weight:500}
			.consensus-admin details{margin:10px 0;background:oklch(100% 0 0);border:1px solid oklch(88% 0.005 260);border-radius:6px;padding:8px 12px}
			.consensus-admin summary{cursor:pointer;font-weight:600}
			.consensus-admin .consensus-mode-live{color:oklch(45% 0.13 150);font-weight:700}
			.consensus-admin .consensus-mode-test{color:oklch(55% 0.14 70);font-weight:700}
			.consensus-admin .consensus-mode-off{color:oklch(50% 0.01 260);font-weight:700}
		</style>
		<h1>Consensus <small style="font-weight:400">v<?php echo esc_html( CONSENSUS_VERSION ); ?></small></h1>

		<?php if ( 'saved' === $msg ) : ?>
			<div class="notice notice-success"><p>Impostazioni salvate. Ho svuotato le cache che conosco: se il sito ne usa un'altra, svuotala a mano.</p></div>
		<?php elseif ( 'imported' === $msg ) : ?>
			<div class="notice notice-success"><p>Configurazione importata. La modalità non è cambiata.</p></div>
		<?php elseif ( 'json_error' === $msg ) : ?>
			<div class="notice notice-error"><p>Il JSON non è valido: non ho cambiato niente.</p></div>
		<?php elseif ( 'log' === $msg ) : ?>
			<div class="notice notice-success"><p>Registro importato: <?php echo esc_html( number_format_i18n( absint( $_GET['n'] ?? 0 ) ) ); // phpcs:ignore ?> righe nuove.</p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'consensus_save' ); ?>
			<input type="hidden" name="action" value="consensus_save">
			<input type="hidden" name="consensus_action" value="save">

			<h2>Generale</h2>
			<table class="form-table" role="presentation">
				<tr><th>Modalità</th><td>
					<?php foreach ( array( 'off' => 'Spento', 'test' => 'Test (solo amministratori)', 'live' => 'Attivo per tutti' ) as $k => $v ) : ?>
						<label style="margin-right:16px"><input type="radio" name="<?php echo esc_attr( $field( 'mode' ) ); ?>" value="<?php echo esc_attr( $k ); ?>" <?php checked( $s['mode'], $k ); ?>> <span class="consensus-mode-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $v ); ?></span></label>
					<?php endforeach; ?>
					<p class="description">In test il banner compare solo a chi è collegato come amministratore: serve per controllare testi, stile e cookie prima di attivarlo.</p>
				</td></tr>
				<tr><th>Lingue</th><td>
					<?php foreach ( $langs as $k => $v ) : ?>
						<label style="margin-right:12px"><input type="checkbox" name="<?php echo esc_attr( $field( 'languages' ) ); ?>[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, $s['languages'], true ) ); ?>> <?php echo esc_html( $v ); ?></label>
					<?php endforeach; ?>
					<p>Predefinita: <select name="<?php echo esc_attr( $field( 'default_lang' ) ); ?>"><?php foreach ( $langs as $k => $v ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $s['default_lang'], $k ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select></p>
					<p class="description">La lingua si legge da WPML o Polylang; senza plugin multilingua si usa la lingua del sito.</p>
				</td></tr>
				<tr><th>Revisione del consenso</th><td>
					<input type="number" min="1" name="<?php echo esc_attr( $field( 'revision' ) ); ?>" value="<?php echo esc_attr( $s['revision'] ); ?>" class="small-text">
					<p class="description">Alzala solo se aggiungi strumenti o finalità nuove: tutti i visitatori rivedranno il banner.</p>
				</td></tr>
				<tr><th>Aspetto</th><td>
					Layout <select name="<?php echo esc_attr( $field( 'layout' ) ); ?>"><?php foreach ( array( 'box', 'cloud', 'bar' ) as $v ) : ?><option <?php selected( $s['layout'], $v ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select>
					Posizione <select name="<?php echo esc_attr( $field( 'position' ) ); ?>"><?php foreach ( array( 'middle center', 'bottom center', 'bottom left', 'bottom right', 'top center', 'bottom', 'top' ) as $v ) : ?><option <?php selected( $s['position'], $v ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select>
					<p><label><input type="checkbox" name="<?php echo esc_attr( $field( 'block_interaction' ) ); ?>" value="1" <?php checked( $s['block_interaction'] ); ?>> Pagina bloccata finché il visitatore non sceglie</label></p>
					<p><label><input type="checkbox" name="<?php echo esc_attr( $field( 'show_reopen' ) ); ?>" value="1" <?php checked( $s['show_reopen'] ); ?>> Pulsante fisso in basso a sinistra per riaprire le preferenze</label></p>
					<p class="description">In alternativa al pulsante, metti lo shortcode <code>[consensus_cookies]</code> nel footer.</p>
				</td></tr>
				<tr><th>Colori e font</th><td>
					<?php foreach ( array( 'bg' => 'Sfondo', 'ink' => 'Testo', 'accent' => 'Pulsanti', 'on_accent' => 'Testo dei pulsanti' ) as $k => $v ) : ?>
						<p><label><?php echo esc_html( $v ); ?> <input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'colors' ) . '[' . $k . ']' ); ?>" value="<?php echo esc_attr( $s['colors'][ $k ] ); ?>"></label></p>
					<?php endforeach; ?>
					<p><label>Font <input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'font' ) ); ?>" value="<?php echo esc_attr( $s['font'] ); ?>" placeholder="inherit"></label></p>
					<p class="description">Qualsiasi colore CSS (meglio oklch). Il font deve essere già caricato dal tema.</p>
				</td></tr>
			</table>

			<h2>Pagine legali</h2>
			<table class="form-table" role="presentation">
				<?php foreach ( $s['languages'] as $l ) : $u = $s['urls'][ $l ] ?? array(); ?>
					<tr><th><?php echo esc_html( $langs[ $l ] ); ?></th><td>
						<p><input type="url" class="large-text" placeholder="Cookie policy" name="<?php echo esc_attr( $field( 'urls' ) . '[' . $l . '][cookies]' ); ?>" value="<?php echo esc_attr( $u['cookies'] ?? '' ); ?>"></p>
						<p><input type="url" class="large-text" placeholder="Privacy policy" name="<?php echo esc_attr( $field( 'urls' ) . '[' . $l . '][privacy]' ); ?>" value="<?php echo esc_attr( $u['privacy'] ?? '' ); ?>"></p>
					</td></tr>
				<?php endforeach; ?>
			</table>
			<p class="description">Se lasci vuoto si usa la privacy policy impostata in WordPress; se manca anche quella, i link spariscono e resta il testo.</p>

			<h2>Testi</h2>
			<p class="description">Lascia vuoto un campo per usare il testo predefinito (lo vedi in grigio). Puoi usare <code>&lt;a&gt;</code>, <code>&lt;strong&gt;</code>, <code>{cookies_url}</code> e <code>{privacy_url}</code>.</p>
			<?php foreach ( $s['languages'] as $l ) : ?>
				<details>
					<summary><?php echo esc_html( $langs[ $l ] ); ?> <?php echo ! empty( $s['texts'][ $l ] ) ? '· ' . count( $s['texts'][ $l ] ) . ' testi personalizzati' : '· testi predefiniti'; ?></summary>
					<table class="consensus-texts">
						<?php foreach ( $keys as $k => $label ) : $long = in_array( $k, array( 'desc', 'intro', 'necD', 'anaD', 'mktD', 'moreD', 'footer' ), true ); ?>
							<tr><th><?php echo esc_html( $label ); ?></th><td>
								<?php if ( $long ) : ?>
									<textarea rows="2" name="<?php echo esc_attr( $field( 'texts' ) . '[' . $l . '][' . $k . ']' ); ?>" placeholder="<?php echo esc_attr( $defs[ $l ][ $k ] ?? '' ); ?>"><?php echo esc_textarea( $s['texts'][ $l ][ $k ] ?? '' ); ?></textarea>
								<?php else : ?>
									<input type="text" name="<?php echo esc_attr( $field( 'texts' ) . '[' . $l . '][' . $k . ']' ); ?>" placeholder="<?php echo esc_attr( $defs[ $l ][ $k ] ?? '' ); ?>" value="<?php echo esc_attr( $s['texts'][ $l ][ $k ] ?? '' ); ?>">
								<?php endif; ?>
							</td></tr>
						<?php endforeach; ?>
					</table>
				</details>
			<?php endforeach; ?>

			<h2>CSS del sito</h2>
			<textarea class="code" rows="10" name="<?php echo esc_attr( $field( 'custom_css' ) ); ?>"><?php echo esc_textarea( $s['custom_css'] ); ?></textarea>
			<p class="description">Si aggiunge dopo lo stile di base. Le variabili di CookieConsent (<code>--cc-*</code>) vanno dentro <code>#cc-main { }</code>.</p>

			<h2>Avanzate</h2>
			<details>
				<summary>Blocco script, cookie, dataLayer, statistiche</summary>
				<table class="form-table" role="presentation">
					<tr><th>Script registrati (handle | categoria)</th><td><textarea class="code" rows="3" name="<?php echo esc_attr( $field( 'gated_handles' ) ); ?>"><?php echo esc_textarea( $s['gated_handles'] ); ?></textarea>
						<p class="description">Handle di <code>wp_enqueue_script</code> che partono solo con il consenso. Categorie: analytics, marketing.</p></td></tr>
					<tr><th>Script nell'HTML (regex | categoria)</th><td><textarea class="code" rows="4" name="<?php echo esc_attr( $field( 'html_rules' ) ); ?>"><?php echo esc_textarea( $s['html_rules'] ); ?></textarea>
						<p class="description">Per pixel e script scritti a mano (opzioni del tema, plugin che non usano wp_enqueue). Espressione regolare PHP completa di delimitatori.</p></td></tr>
					<tr><th>Cookie da cancellare (categoria | nome o /regex/)</th><td><textarea class="code" rows="4" name="<?php echo esc_attr( $field( 'autoclear' ) ); ?>"><?php echo esc_textarea( $s['autoclear'] ); ?></textarea></td></tr>
					<tr><th>Google Tag Manager</th><td><input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'gtm_id' ) ); ?>" value="<?php echo esc_attr( $s['gtm_id'] ); ?>" placeholder="GTM-XXXXXXX">
						<p class="description">Facoltativo. Se lo inserisci, Consensus carica GTM subito dopo il consenso predefinito, solo quando il banner è attivo (in test solo per gli amministratori). Togli ogni altro snippet GTM dal sito (tema, Elementor, altri plugin), altrimenti si carica due volte.</p></td></tr>
					<tr><th>Cookie del consenso</th><td><input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'cookie_name' ) ); ?>" value="<?php echo esc_attr( $s['cookie_name'] ); ?>"> durata <input type="number" class="small-text" name="<?php echo esc_attr( $field( 'cookie_days' ) ); ?>" value="<?php echo esc_attr( $s['cookie_days'] ); ?>"> giorni
						<p class="description">Se migri da un banner su misura, tieni il nome vecchio: chi ha già scelto non rivede il banner.</p></td></tr>
					<tr><th>Prefisso dataLayer</th><td><input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'dl_prefix' ) ); ?>" value="<?php echo esc_attr( $s['dl_prefix'] ); ?>">
						<p class="description">Evento <code><?php echo esc_html( $s['dl_prefix'] ); ?>_update</code> con <code><?php echo esc_html( $s['dl_prefix'] ); ?>_analytics</code> e <code><?php echo esc_html( $s['dl_prefix'] ); ?>_marketing</code>. Se GTM usa già un evento, non cambiarlo.</p></td></tr>
					<tr><th>Shortcode extra</th><td><input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'shortcodes' ) ); ?>" value="<?php echo esc_attr( $s['shortcodes'] ); ?>">
						<p class="description">Nomi vecchi ancora presenti nel footer, separati da virgola (oltre a <code>consensus_cookies</code>).</p></td></tr>
					<tr><th>Opzioni</th><td>
						<p><label><input type="checkbox" name="<?php echo esc_attr( $field( 'remove_cookieyes' ) ); ?>" value="1" <?php checked( $s['remove_cookieyes'] ); ?>> Nascondi CookieYes se è ancora attivo</label></p>
						<p><label><input type="checkbox" name="<?php echo esc_attr( $field( 'strip_fb_noscript' ) ); ?>" value="1" <?php checked( $s['strip_fb_noscript'] ); ?>> Togli il pixel Meta &lt;noscript&gt; (non si può condizionare)</label></p>
					</td></tr>
					<tr><th>Chi vede le statistiche</th><td><input type="text" class="regular-text code" name="<?php echo esc_attr( $field( 'stats_cap' ) ); ?>" value="<?php echo esc_attr( $s['stats_cap'] ); ?>">
						<p class="description">Capability WordPress, es. <code>manage_options</code> o <code>manage_woocommerce</code> per i gestori del negozio.</p></td></tr>
					<tr><th>Note sui cambi del banner</th><td><textarea class="code" rows="3" name="<?php echo esc_attr( $field( 'notes' ) ); ?>" placeholder="2027-01-15 | Nuovo titolo"><?php echo esc_textarea( $s['notes'] ); ?></textarea>
						<p class="description">AAAA-MM-GG | testo. Compaiono nelle statistiche e diventano filtri rapidi "prima/dopo".</p></td></tr>
				</table>
			</details>

			<?php submit_button( 'Salva' ); ?>
		</form>

		<h2>Copia la configurazione su un altro sito</h2>
		<p>Esporta da qui e incolla nel campo di importazione dell'altro sito. La modalità non viene copiata.</p>
		<textarea class="code" rows="6" readonly onclick="this.select()"><?php echo esc_textarea( wp_json_encode( $export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?></textarea>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'consensus_save' ); ?>
			<input type="hidden" name="action" value="consensus_save">
			<input type="hidden" name="consensus_action" value="import_json">
			<p><textarea class="code" rows="6" name="consensus_json" placeholder="Incolla qui il JSON da importare"></textarea></p>
			<?php submit_button( 'Importa configurazione', 'secondary' ); ?>
		</form>

		<?php if ( $legacy ) : ?>
			<h2>Registro di un banner precedente</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'consensus_save' ); ?>
				<input type="hidden" name="action" value="consensus_save">
				<input type="hidden" name="consensus_action" value="import_log">
				<p>Ho trovato
					<select name="consensus_legacy"><?php foreach ( $legacy as $t ) : ?><option><?php echo esc_html( $t ); ?></option><?php endforeach; ?></select>.
					Copia i consensi nel nuovo registro, così le statistiche continuano. La tabella vecchia resta com'è e ripetere l'importazione non crea doppioni.</p>
				<?php submit_button( 'Importa registro', 'secondary' ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
