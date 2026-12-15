<?php
/**
 * Registro anonimo dei consensi: niente IP né dati personali.
 * Si salvano ID casuale del consenso, scelta, categorie, revisione, lingua,
 * tipo di dispositivo e percorso della pagina.
 */

defined( 'ABSPATH' ) || exit;

define( 'CONSENSUS_DB_VERSION', 1 );

function consensus_table() {
	global $wpdb;
	return $wpdb->prefix . 'consensus_log';
}

function consensus_install() {
	global $wpdb;
	$table   = consensus_table();
	$charset = $wpdb->get_charset_collate();
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta(
		"CREATE TABLE {$table} (
			id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
			consent_id varchar(64) NOT NULL,
			action varchar(20) NOT NULL,
			categories varchar(100) NOT NULL,
			revision smallint(5) unsigned NOT NULL,
			lang char(2) NOT NULL,
			device varchar(10) NOT NULL DEFAULT '',
			page varchar(255) NOT NULL,
			created_at datetime NOT NULL,
			PRIMARY KEY  (id),
			KEY consent_id (consent_id),
			KEY created_at (created_at)
		) {$charset};"
	);
	update_option( 'consensus_db_version', CONSENSUS_DB_VERSION, false );
	add_option( 'consensus_settings', consensus_sanitize_settings( consensus_defaults() ), '', true );
}

/* Dopo un aggiornamento del plugin la tabella si crea o si aggiorna da sola. */
add_action( 'plugins_loaded', function () {
	if ( (int) get_option( 'consensus_db_version', 0 ) < CONSENSUS_DB_VERSION ) {
		consensus_install();
	}
} );

/** Categoria del dispositivo dallo user agent (si salva solo la categoria). */
function consensus_device_from_ua( $ua ) {
	$ua = (string) $ua;
	if ( '' === $ua ) {
		return '';
	}
	if ( preg_match( '/iPad|Tablet|PlayBook|Silk|Kindle/i', $ua ) || ( preg_match( '/Android/i', $ua ) && ! preg_match( '/Mobile/i', $ua ) ) ) {
		return 'tablet';
	}
	if ( preg_match( '/Mobi|iPhone|iPod|Android|BlackBerry|Opera Mini|IEMobile/i', $ua ) ) {
		return 'mobile';
	}
	return 'desktop';
}

add_action( 'rest_api_init', function () {
	register_rest_route(
		'consensus/v1',
		'/log',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => 'consensus_rest_log',
		)
	);
} );

function consensus_rest_log( WP_REST_Request $req ) {
	global $wpdb;
	if ( 'off' === consensus_mode() ) {
		return new WP_REST_Response( array( 'ok' => false ), 403 );
	}
	$id    = substr( preg_replace( '/[^a-zA-Z0-9-]/', '', (string) $req->get_param( 'consentId' ) ), 0, 64 );
	$act   = in_array( $req->get_param( 'action' ), array( 'accept_all', 'reject_all', 'custom' ), true ) ? $req->get_param( 'action' ) : 'custom';
	$cats  = array_intersect( (array) $req->get_param( 'categories' ), consensus_categories() );
	$langs = (array) consensus_get( 'languages' );
	$lang  = in_array( $req->get_param( 'lang' ), $langs, true ) ? $req->get_param( 'lang' ) : consensus_get( 'default_lang' );
	$dev   = in_array( $req->get_param( 'device' ), array( 'mobile', 'tablet', 'desktop' ), true ) ? $req->get_param( 'device' ) : consensus_device_from_ua( isset( $_SERVER['HTTP_USER_AGENT'] ) ? wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) : '' ); // phpcs:ignore
	$page  = substr( (string) wp_parse_url( (string) $req->get_param( 'page' ), PHP_URL_PATH ), 0, 255 );
	if ( '' === $id ) {
		return new WP_REST_Response( array( 'ok' => false ), 400 );
	}
	// Freno contro gli abusi: al massimo 120 registrazioni al minuto in tutto.
	$minute = 'consensus_rate_' . gmdate( 'YmdHi' );
	$count  = (int) get_transient( $minute );
	if ( $count >= 120 ) {
		return new WP_REST_Response( array( 'ok' => false ), 429 );
	}
	set_transient( $minute, $count + 1, 120 );
	$wpdb->insert( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		consensus_table(),
		array(
			'consent_id' => $id,
			'action'     => $act,
			'categories' => implode( ',', $cats ),
			'revision'   => absint( $req->get_param( 'revision' ) ),
			'lang'       => $lang,
			'device'     => $dev,
			'page'       => $page,
			'created_at' => current_time( 'mysql', true ),
		)
	);
	return new WP_REST_Response( array( 'ok' => true ), 201 );
}

/* -------------------------------------------------------------------------
 * Importazione da una versione precedente su misura (es. "Abellaires Consent",
 * tabella {prefix}ab_consent_log). La tabella vecchia resta com'è.
 * ---------------------------------------------------------------------- */
function consensus_legacy_tables() {
	global $wpdb;
	$found = array();
	foreach ( (array) apply_filters( 'consensus_legacy_tables', array( 'ab_consent_log', 'voila_consent_log', 'vl_consent_log' ) ) as $name ) {
		$t = $wpdb->prefix . $name;
		if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t ) ) === $t ) { // phpcs:ignore
			$found[] = $t;
		}
	}
	return $found;
}

/** Copia le righe che non sono già state importate. Restituisce il numero di righe copiate. */
function consensus_import_legacy( $legacy ) {
	global $wpdb;
	if ( ! in_array( $legacy, consensus_legacy_tables(), true ) ) {
		return 0;
	}
	$t       = consensus_table();
	$has_dev = (bool) $wpdb->get_var( "SHOW COLUMNS FROM {$legacy} LIKE 'device'" ); // phpcs:ignore
	$dev     = $has_dev ? 'o.device' : "''";
	// Si salta ciò che c'è già (stesso consent_id, azione e istante): importare due volte non duplica.
	return (int) $wpdb->query( // phpcs:ignore
		"INSERT INTO {$t} (consent_id, action, categories, revision, lang, device, page, created_at)
		 SELECT o.consent_id, o.action, o.categories, o.revision, o.lang, {$dev}, o.page, o.created_at
		 FROM {$legacy} o
		 WHERE NOT EXISTS (
			SELECT 1 FROM {$t} n WHERE n.consent_id = o.consent_id AND n.action = o.action AND n.created_at = o.created_at
		 )
		 ORDER BY o.id"
	);
}
