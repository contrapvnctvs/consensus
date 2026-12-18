<?php
/**
 * Plugin Name:       Consensus
 * Plugin URI:        https://github.com/contrapvnctvs/consensus
 * Description:       Banner cookie leggero e ospitato sul sito (CookieConsent v3), Google Consent Mode v2, blocco degli script di terzi e registro anonimo dei consensi. Testi, colori e regole si impostano per sito; il codice si aggiorna da GitHub.
 * Version:           1.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Gaetano
 * License:           GPL-2.0-or-later
 * Text Domain:       consensus
 * Update URI:        https://github.com/contrapvnctvs/consensus
 */

defined( 'ABSPATH' ) || exit;

define( 'CONSENSUS_VERSION', '1.1.0' );
define( 'CONSENSUS_FILE', __FILE__ );
define( 'CONSENSUS_DIR', plugin_dir_path( __FILE__ ) );
define( 'CONSENSUS_URL', plugin_dir_url( __FILE__ ) );
define( 'CONSENSUS_CC_VERSION', '3.3.1' );

if ( ! defined( 'CONSENSUS_REPO' ) ) {
	define( 'CONSENSUS_REPO', 'https://github.com/contrapvnctvs/consensus/' );
}

require_once CONSENSUS_DIR . 'includes/settings.php';
require_once CONSENSUS_DIR . 'includes/texts.php';
require_once CONSENSUS_DIR . 'includes/frontend.php';
require_once CONSENSUS_DIR . 'includes/log.php';
require_once CONSENSUS_DIR . 'includes/admin.php';
require_once CONSENSUS_DIR . 'includes/timeline.php';
require_once CONSENSUS_DIR . 'includes/stats.php';

register_activation_hook( __FILE__, 'consensus_install' );

/*
 * Aggiornamenti da GitHub: ogni release pubblicata con l'allegato consensus.zip
 * compare in Bacheca › Aggiornamenti come un plugin qualsiasi.
 * Disattivabile con define( 'CONSENSUS_DISABLE_UPDATES', true ) in wp-config.php.
 */
if ( ! ( defined( 'CONSENSUS_DISABLE_UPDATES' ) && CONSENSUS_DISABLE_UPDATES ) && is_readable( CONSENSUS_DIR . 'vendor/plugin-update-checker/load-v6p0.php' ) ) {
	require_once CONSENSUS_DIR . 'vendor/plugin-update-checker/load-v6p0.php';
	$consensus_updater = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker( CONSENSUS_REPO, __FILE__, 'consensus' );
	$consensus_updater->getVcsApi()->enableReleaseAssets( '/consensus\.zip($|[?&#])/i' );
	if ( defined( 'CONSENSUS_GITHUB_TOKEN' ) && CONSENSUS_GITHUB_TOKEN ) {
		$consensus_updater->setAuthentication( CONSENSUS_GITHUB_TOKEN );
	}
}
