<?php
/**
 * Strumenti › Statistiche consensi e widget in bacheca.
 * Conta la PRIMA scelta di ogni visitatore (consent_id). Etichette nella lingua
 * dell'utente collegato (it, ca, es, fr, en), perché la pagina la legge il cliente.
 */

defined( 'ABSPATH' ) || exit;

function consensus_t( $key ) {
	static $t = null;
	if ( null === $t ) {
		$all = array(
			'it' => array(
				'menu' => 'Statistiche consensi', 'widget' => 'Cookie: tasso di accettazione',
				'intro' => 'Prima scelta di ogni visitatore nel banner. Orari del sito (%s). Tasso di accettazione = "accetta tutto" sul totale delle decisioni.',
				'from' => 'Dal', 'to' => 'Al', 'device' => 'Dispositivo', 'lang' => 'Lingua', 'apply' => 'Applica', 'all' => 'Tutti',
				'mobile' => 'Smartphone', 'tablet' => 'Tablet', 'desktop' => 'Computer', 'unknown' => 'Senza dato',
				'last7' => 'Ultimi 7 giorni', 'last30' => 'Ultimi 30 giorni', 'before' => 'Prima del %s', 'since' => 'Dal %s', 'everything' => 'Tutto',
				'rate' => 'Tasso di accettazione', 'points' => 'punti', 'decisions' => 'Decisioni', 'rej' => 'Rifiuta tutto', 'cus' => 'Scelta personalizzata', 'ana' => 'Accetta statistiche', 'mkt' => 'Accetta pubblicità',
				'few' => 'Poche decisioni in questo filtro: differenze più piccole del margine (± punti) possono essere casuali.',
				'by_dev' => 'Per dispositivo', 'by_lang' => 'Per lingua', 'by_day' => 'Per giorno', 'changes' => 'Modifiche al banner',
				'none' => 'Nessuna decisione in questo periodo.', 'accept' => 'Accettazione', 'none7' => 'Nessuna decisione negli ultimi 7 giorni.',
				'w_line' => 'accettano i cookie · %s decisioni, ultimi 7 giorni', 'w_vs' => 'rispetto ai 7 giorni precedenti (%s %%, %s decisioni).',
				'w_noise' => 'Differenza dentro il margine di errore (± %s punti): non è ancora affidabile.', 'w_sig' => 'Differenza più grande del margine di errore (± %s punti).',
				'details' => 'Dettaglio per date, dispositivo e lingua →',
			),
			'ca' => array(
				'menu' => 'Galetes: consentiments', 'widget' => 'Galetes: taxa d\'acceptació',
				'intro' => 'Primera tria de cada visitant al banner. Hores en horari del web (%s). Taxa d\'acceptació = "accepta-ho tot" sobre el total de decisions.',
				'from' => 'Des de', 'to' => 'Fins a', 'device' => 'Dispositiu', 'lang' => 'Idioma', 'apply' => 'Aplica', 'all' => 'Tots',
				'mobile' => 'Mòbil', 'tablet' => 'Tauleta', 'desktop' => 'Ordinador', 'unknown' => 'Sense dada',
				'last7' => 'Últims 7 dies', 'last30' => 'Últims 30 dies', 'before' => 'Abans del %s', 'since' => 'Des del %s', 'everything' => 'Tot',
				'rate' => 'Taxa d\'acceptació', 'points' => 'punts', 'decisions' => 'Decisions', 'rej' => 'Rebutja-ho tot', 'cus' => 'Tria personalitzada', 'ana' => 'Accepta estadístiques', 'mkt' => 'Accepta publicitat',
				'few' => 'Poques decisions en aquest filtre: diferències més petites que el marge (± punts) poden ser casualitat.',
				'by_dev' => 'Per dispositiu', 'by_lang' => 'Per idioma', 'by_day' => 'Per dia', 'changes' => 'Canvis al banner',
				'none' => 'Cap decisió en aquest període.', 'accept' => 'Acceptació', 'none7' => 'Cap decisió als últims 7 dies.',
				'w_line' => 'accepten les galetes · %s decisions, últims 7 dies', 'w_vs' => 'respecte als 7 dies anteriors (%s %%, %s decisions).',
				'w_noise' => 'Diferència dins del marge d\'error (± %s punts): encara no és fiable.', 'w_sig' => 'Diferència més gran que el marge d\'error (± %s punts).',
				'details' => 'Veure el detall per dates, dispositiu i idioma →',
			),
			'es' => array(
				'menu' => 'Cookies: consentimientos', 'widget' => 'Cookies: tasa de aceptación',
				'intro' => 'Primera elección de cada visitante en el banner. Horas en horario de la web (%s). Tasa de aceptación = "aceptar todo" sobre el total de decisiones.',
				'from' => 'Desde', 'to' => 'Hasta', 'device' => 'Dispositivo', 'lang' => 'Idioma', 'apply' => 'Aplicar', 'all' => 'Todos',
				'mobile' => 'Móvil', 'tablet' => 'Tableta', 'desktop' => 'Ordenador', 'unknown' => 'Sin dato',
				'last7' => 'Últimos 7 días', 'last30' => 'Últimos 30 días', 'before' => 'Antes del %s', 'since' => 'Desde el %s', 'everything' => 'Todo',
				'rate' => 'Tasa de aceptación', 'points' => 'puntos', 'decisions' => 'Decisiones', 'rej' => 'Rechaza todo', 'cus' => 'Elección personalizada', 'ana' => 'Acepta estadísticas', 'mkt' => 'Acepta publicidad',
				'few' => 'Pocas decisiones en este filtro: diferencias menores que el margen (± puntos) pueden ser casualidad.',
				'by_dev' => 'Por dispositivo', 'by_lang' => 'Por idioma', 'by_day' => 'Por día', 'changes' => 'Cambios en el banner',
				'none' => 'Ninguna decisión en este periodo.', 'accept' => 'Aceptación', 'none7' => 'Ninguna decisión en los últimos 7 días.',
				'w_line' => 'aceptan las cookies · %s decisiones, últimos 7 días', 'w_vs' => 'respecto a los 7 días anteriores (%s %%, %s decisiones).',
				'w_noise' => 'Diferencia dentro del margen de error (± %s puntos): aún no es fiable.', 'w_sig' => 'Diferencia mayor que el margen de error (± %s puntos).',
				'details' => 'Ver el detalle por fechas, dispositivo e idioma →',
			),
			'fr' => array(
				'menu' => 'Cookies : consentements', 'widget' => 'Cookies : taux d\'acceptation',
				'intro' => 'Premier choix de chaque visiteur dans le bandeau. Heures du site (%s). Taux d\'acceptation = « tout accepter » sur le total des décisions.',
				'from' => 'Du', 'to' => 'Au', 'device' => 'Appareil', 'lang' => 'Langue', 'apply' => 'Appliquer', 'all' => 'Tous',
				'mobile' => 'Mobile', 'tablet' => 'Tablette', 'desktop' => 'Ordinateur', 'unknown' => 'Sans donnée',
				'last7' => '7 derniers jours', 'last30' => '30 derniers jours', 'before' => 'Avant le %s', 'since' => 'Depuis le %s', 'everything' => 'Tout',
				'rate' => 'Taux d\'acceptation', 'points' => 'points', 'decisions' => 'Décisions', 'rej' => 'Tout refuser', 'cus' => 'Choix personnalisé', 'ana' => 'Accepte statistiques', 'mkt' => 'Accepte publicité',
				'few' => 'Peu de décisions dans ce filtre : des écarts inférieurs à la marge (± points) peuvent être dus au hasard.',
				'by_dev' => 'Par appareil', 'by_lang' => 'Par langue', 'by_day' => 'Par jour', 'changes' => 'Modifications du bandeau',
				'none' => 'Aucune décision sur cette période.', 'accept' => 'Acceptation', 'none7' => 'Aucune décision ces 7 derniers jours.',
				'w_line' => 'acceptent les cookies · %s décisions, 7 derniers jours', 'w_vs' => 'par rapport aux 7 jours précédents (%s %%, %s décisions).',
				'w_noise' => 'Écart dans la marge d\'erreur (± %s points) : pas encore fiable.', 'w_sig' => 'Écart supérieur à la marge d\'erreur (± %s points).',
				'details' => 'Voir le détail par dates, appareil et langue →',
			),
			'en' => array(
				'menu' => 'Cookie consents', 'widget' => 'Cookies: acceptance rate',
				'intro' => 'First choice of each visitor in the banner. Site time zone (%s). Acceptance rate = "accept all" over all decisions.',
				'from' => 'From', 'to' => 'To', 'device' => 'Device', 'lang' => 'Language', 'apply' => 'Apply', 'all' => 'All',
				'mobile' => 'Mobile', 'tablet' => 'Tablet', 'desktop' => 'Desktop', 'unknown' => 'No data',
				'last7' => 'Last 7 days', 'last30' => 'Last 30 days', 'before' => 'Before %s', 'since' => 'Since %s', 'everything' => 'All time',
				'rate' => 'Acceptance rate', 'points' => 'points', 'decisions' => 'Decisions', 'rej' => 'Reject all', 'cus' => 'Custom choice', 'ana' => 'Accept statistics', 'mkt' => 'Accept advertising',
				'few' => 'Few decisions in this filter: differences smaller than the margin (± points) may be chance.',
				'by_dev' => 'By device', 'by_lang' => 'By language', 'by_day' => 'By day', 'changes' => 'Banner changes',
				'none' => 'No decisions in this period.', 'accept' => 'Acceptance', 'none7' => 'No decisions in the last 7 days.',
				'w_line' => 'accept cookies · %s decisions, last 7 days', 'w_vs' => 'vs the previous 7 days (%s %%, %s decisions).',
				'w_noise' => 'Difference within the margin of error (± %s points): not reliable yet.', 'w_sig' => 'Difference larger than the margin of error (± %s points).',
				'details' => 'See details by date, device and language →',
			),
		);
		$l     = consensus_admin_lang();
		$extra = consensus_timeline_strings();
		$t     = ( isset( $all[ $l ] ) ? $all[ $l ] : $all['en'] ) + ( isset( $extra[ $l ] ) ? $extra[ $l ] : $extra['en'] );
	}
	return isset( $t[ $key ] ) ? $t[ $key ] : $key;
}

function consensus_stats_cap() {
	return (string) consensus_get( 'stats_cap' );
}

add_action( 'admin_menu', function () {
	add_management_page( consensus_t( 'menu' ), consensus_t( 'menu' ), consensus_stats_cap(), 'consensus-stats', 'consensus_stats_page' );
} );

/** Note "AAAA-MM-GG | testo" dalle impostazioni. */
function consensus_notes() {
	$out = array();
	foreach ( consensus_pairs( consensus_get( 'notes' ) ) as $p ) {
		if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $p[0] ) ) {
			$out[ $p[0] ] = $p[1];
		}
	}
	ksort( $out );
	return $out;
}

function consensus_agg( $rows ) {
	$a = array( 'n' => 0, 'all' => 0, 'rej' => 0, 'cus' => 0, 'ana' => 0, 'mkt' => 0 );
	foreach ( $rows as $r ) {
		$a['n']++;
		if ( 'accept_all' === $r->action ) {
			$a['all']++;
		} elseif ( 'reject_all' === $r->action ) {
			$a['rej']++;
		} else {
			$a['cus']++;
		}
		$cats = explode( ',', $r->categories );
		if ( in_array( 'analytics', $cats, true ) ) {
			$a['ana']++;
		}
		if ( in_array( 'marketing', $cats, true ) ) {
			$a['mkt']++;
		}
	}
	return $a;
}

function consensus_pct( $x, $n ) {
	return $n ? round( 100 * $x / $n, 1 ) : 0;
}

/** Margine di errore approssimato (95 %) in punti percentuali. */
function consensus_margin( $x, $n ) {
	if ( $n < 1 ) {
		return 0;
	}
	$p = $x / $n;
	return round( 100 * 1.96 * sqrt( $p * ( 1 - $p ) / $n ), 1 );
}

/** Prima scelta di ogni visitatore tra due date locali (Y-m-d). */
function consensus_first_rows( $from, $to ) {
	return consensus_first_rows_ts(
		( new DateTime( $from . ' 00:00:00', wp_timezone() ) )->getTimestamp(),
		( new DateTime( $to . ' 23:59:59', wp_timezone() ) )->getTimestamp()
	);
}

/** Prima scelta di ogni visitatore tra due istanti unix (estremi inclusi). */
function consensus_first_rows_ts( $from_ts, $to_ts ) {
	global $wpdb;
	$t    = consensus_table();
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT l.action, l.categories, l.lang, l.device, l.created_at FROM {$t} l
			 JOIN ( SELECT MIN(id) AS mid FROM {$t} GROUP BY consent_id ) f ON f.mid = l.id
			 WHERE l.created_at BETWEEN %s AND %s", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
			gmdate( 'Y-m-d H:i:s', (int) $from_ts ),
			gmdate( 'Y-m-d H:i:s', (int) $to_ts )
		)
	);
	foreach ( (array) $rows as $r ) {
		$r->dev = '' === $r->device ? 'unknown' : $r->device;
		$r->ts  = strtotime( $r->created_at . ' UTC' );
		$r->day = wp_date( 'Y-m-d', $r->ts );
	}
	return (array) $rows;
}

function consensus_device_labels() {
	return array( 'mobile' => consensus_t( 'mobile' ), 'tablet' => consensus_t( 'tablet' ), 'desktop' => consensus_t( 'desktop' ), 'unknown' => consensus_t( 'unknown' ) );
}

function consensus_stats_page() {
	if ( ! current_user_can( consensus_stats_cap() ) ) {
		return;
	}
	global $wpdb;
	$t     = consensus_table();
	$now   = new DateTime( 'now', wp_timezone() );
	$re    = '/^\d{4}-\d{2}-\d{2}$/';
	$first = $wpdb->get_var( "SELECT MIN(created_at) FROM {$t}" ); // phpcs:ignore
	$first_day = $first ? get_date_from_gmt( $first, 'Y-m-d' ) : $now->format( 'Y-m-d' );
	$today     = $now->format( 'Y-m-d' );

	// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidationSanitization
	$from = isset( $_GET['from'] ) && preg_match( $re, $_GET['from'] ) ? $_GET['from'] : max( $first_day, ( clone $now )->modify( '-29 days' )->format( 'Y-m-d' ) );
	$to   = isset( $_GET['to'] ) && preg_match( $re, $_GET['to'] ) ? $_GET['to'] : $today;
	if ( $from > $to ) {
		list( $from, $to ) = array( $to, $from );
	}
	$devices   = array( '' => consensus_t( 'all' ) ) + consensus_device_labels();
	$lang_name = consensus_known_languages();
	$langs     = array( '' => consensus_t( 'all' ) );
	foreach ( (array) consensus_get( 'languages' ) as $l ) {
		$langs[ $l ] = $lang_name[ $l ];
	}
	$dev  = isset( $_GET['device'] ) && isset( $devices[ $_GET['device'] ] ) ? $_GET['device'] : '';
	$lang = isset( $_GET['lang'] ) && isset( $langs[ $_GET['lang'] ] ) ? $_GET['lang'] : '';
	// phpcs:enable

	$rows       = consensus_first_rows( $from, $to );
	$match_dev  = function ( $r ) use ( $dev ) { return '' === $dev || $r->dev === $dev; };
	$match_lang = function ( $r ) use ( $lang ) { return '' === $lang || $r->lang === $lang; };
	$sel        = array_filter( $rows, function ( $r ) use ( $match_dev, $match_lang ) { return $match_dev( $r ) && $match_lang( $r ); } );
	$total      = consensus_agg( $sel );

	$by_dev = $by_lang = $by_day = array();
	foreach ( array_filter( $rows, $match_lang ) as $r ) {
		$by_dev[ $r->dev ][] = $r;
	}
	foreach ( array_filter( $rows, $match_dev ) as $r ) {
		$by_lang[ $r->lang ][] = $r;
	}
	foreach ( $sel as $r ) {
		$by_day[ $r->day ][] = $r;
	}
	krsort( $by_day );

	$base   = admin_url( 'tools.php?page=consensus-stats' );
	$keep   = array( 'device' => $dev, 'lang' => $lang );
	$preset = function ( $f, $tt ) use ( $base, $keep ) {
		return esc_url( add_query_arg( array_filter( array_merge( $keep, array( 'from' => $f, 'to' => $tt ) ) ), $base ) );
	};
	$events = consensus_timeline();
	$notes  = array();
	foreach ( array_slice( $events, -3 ) as $e ) {
		$notes[ wp_date( 'Y-m-d', $e['ts'] ) ] = $e['text'];
	}
	$marked = array();
	foreach ( $events as $e ) {
		$marked[ wp_date( 'Y-m-d', $e['ts'] ) ] = true;
	}
	$d7     = ( clone $now )->modify( '-6 days' )->format( 'Y-m-d' );
	$d30    = ( clone $now )->modify( '-29 days' )->format( 'Y-m-d' );
	$fmt    = function ( $d ) {
		return date_i18n( 'j/m/Y', strtotime( $d . ' 12:00:00' ) );
	};
	?>
	<div class="wrap consensus-cs">
		<style>
			.consensus-cs .f{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;margin:16px 0 8px}
			.consensus-cs .f label{display:flex;flex-direction:column;gap:4px;font-weight:600}
			.consensus-cs .presets{margin:6px 0 18px;display:flex;flex-wrap:wrap;gap:6px}
			.consensus-cs .presets a{padding:3px 10px;border:1px solid oklch(85% 0.01 260);border-radius:999px;text-decoration:none;background:oklch(98.5% 0.003 260)}
			.consensus-cs .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin:12px 0 18px}
			.consensus-cs .card2{background:oklch(100% 0 0);border:1px solid oklch(90% 0.005 260);border-radius:12px;padding:14px 16px}
			.consensus-cs .card2 .v{font-size:28px;font-weight:700;line-height:1.1;color:oklch(22% 0.01 260)}
			.consensus-cs .card2 .l{color:oklch(45% 0.012 267);margin-top:4px}
			.consensus-cs .card2.main{background:oklch(96% 0.03 255);border-color:oklch(70% 0.1 255)}
			.consensus-cs .note{background:oklch(97.5% 0.01 255);border-left:4px solid oklch(65% 0.12 255);padding:8px 12px;margin:10px 0}
			.consensus-cs table.widefat td,.consensus-cs table.widefat th{vertical-align:middle}
			.consensus-cs .bar{position:relative;height:10px;border-radius:5px;background:oklch(93% 0.01 260);min-width:120px}
			.consensus-cs .bar span{position:absolute;inset:0 auto 0 0;border-radius:5px;background:oklch(62% 0.13 255)}
			.consensus-cs h2{margin-top:28px}
			.consensus-cs .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(420px,1fr));gap:20px}
		</style>

		<h1><?php echo esc_html( consensus_t( 'menu' ) ); ?></h1>
		<p><?php echo esc_html( sprintf( consensus_t( 'intro' ), wp_timezone_string() ) ); ?></p>

		<form class="f" method="get" action="<?php echo esc_url( admin_url( 'tools.php' ) ); ?>">
			<input type="hidden" name="page" value="consensus-stats">
			<label><?php echo esc_html( consensus_t( 'from' ) ); ?> <input type="date" name="from" value="<?php echo esc_attr( $from ); ?>" min="<?php echo esc_attr( $first_day ); ?>" max="<?php echo esc_attr( $today ); ?>"></label>
			<label><?php echo esc_html( consensus_t( 'to' ) ); ?> <input type="date" name="to" value="<?php echo esc_attr( $to ); ?>" min="<?php echo esc_attr( $first_day ); ?>" max="<?php echo esc_attr( $today ); ?>"></label>
			<label><?php echo esc_html( consensus_t( 'device' ) ); ?>
				<select name="device"><?php foreach ( $devices as $k => $v ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $dev, $k ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select>
			</label>
			<?php if ( count( $langs ) > 2 ) : ?>
			<label><?php echo esc_html( consensus_t( 'lang' ) ); ?>
				<select name="lang"><?php foreach ( $langs as $k => $v ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $lang, $k ); ?>><?php echo esc_html( $v ); ?></option><?php endforeach; ?></select>
			</label>
			<?php endif; ?>
			<?php submit_button( consensus_t( 'apply' ), 'primary', '', false ); ?>
		</form>
		<div class="presets">
			<a href="<?php echo $preset( max( $first_day, $d7 ), $today ); // phpcs:ignore ?>"><?php echo esc_html( consensus_t( 'last7' ) ); ?></a>
			<a href="<?php echo $preset( max( $first_day, $d30 ), $today ); // phpcs:ignore ?>"><?php echo esc_html( consensus_t( 'last30' ) ); ?></a>
			<?php foreach ( array_keys( $notes ) as $d ) : $prev = ( new DateTime( $d, wp_timezone() ) )->modify( '-1 day' )->format( 'Y-m-d' ); ?>
				<?php if ( $prev >= $first_day ) : ?><a href="<?php echo $preset( $first_day, $prev ); // phpcs:ignore ?>"><?php echo esc_html( sprintf( consensus_t( 'before' ), $fmt( $d ) ) ); ?></a><?php endif; ?>
				<a href="<?php echo $preset( max( $first_day, $d ), $today ); // phpcs:ignore ?>"><?php echo esc_html( sprintf( consensus_t( 'since' ), $fmt( $d ) ) ); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo $preset( $first_day, $today ); // phpcs:ignore ?>"><?php echo esc_html( consensus_t( 'everything' ) ); ?></a>
		</div>

		<div class="cards">
			<div class="card2 main"><div class="v"><?php echo esc_html( consensus_pct( $total['all'], $total['n'] ) ); ?> %</div><div class="l"><?php echo esc_html( consensus_t( 'rate' ) ); ?><?php echo $total['n'] ? ' (± ' . esc_html( consensus_margin( $total['all'], $total['n'] ) . ' ' . consensus_t( 'points' ) ) . ')' : ''; ?></div></div>
			<div class="card2"><div class="v"><?php echo esc_html( number_format_i18n( $total['n'] ) ); ?></div><div class="l"><?php echo esc_html( consensus_t( 'decisions' ) ); ?></div></div>
			<div class="card2"><div class="v"><?php echo esc_html( consensus_pct( $total['rej'], $total['n'] ) ); ?> %</div><div class="l"><?php echo esc_html( consensus_t( 'rej' ) ); ?></div></div>
			<div class="card2"><div class="v"><?php echo esc_html( consensus_pct( $total['cus'], $total['n'] ) ); ?> %</div><div class="l"><?php echo esc_html( consensus_t( 'cus' ) ); ?></div></div>
			<div class="card2"><div class="v"><?php echo esc_html( consensus_pct( $total['ana'], $total['n'] ) ); ?> %</div><div class="l"><?php echo esc_html( consensus_t( 'ana' ) ); ?></div></div>
			<div class="card2"><div class="v"><?php echo esc_html( consensus_pct( $total['mkt'], $total['n'] ) ); ?> %</div><div class="l"><?php echo esc_html( consensus_t( 'mkt' ) ); ?></div></div>
		</div>

		<?php if ( $total['n'] > 0 && $total['n'] < 200 ) : ?>
			<div class="note"><?php echo esc_html( consensus_t( 'few' ) ); ?></div>
		<?php endif; ?>

		<h2><?php echo esc_html( consensus_t( 'trend' ) ); ?></h2>
		<?php consensus_stats_chart( $sel, $from, $to, $events, $base, $keep ); ?>

		<h2 id="consensus-compare"><?php echo esc_html( consensus_t( 'compare' ) ); ?></h2>
		<?php consensus_stats_compare( $events, $dev, $lang, $match_dev, $match_lang, $from, $to ); ?>

		<div class="grid">
			<div>
				<h2><?php echo esc_html( consensus_t( 'by_dev' ) ); ?></h2>
				<?php consensus_stats_table( $by_dev, consensus_device_labels() ); ?>
			</div>
			<?php if ( count( $langs ) > 2 ) : ?>
			<div>
				<h2><?php echo esc_html( consensus_t( 'by_lang' ) ); ?></h2>
				<?php consensus_stats_table( $by_lang, array_slice( $langs, 1, null, true ) ); ?>
			</div>
			<?php endif; ?>
		</div>

		<h2><?php echo esc_html( consensus_t( 'by_day' ) ); ?></h2>
		<?php
		$day_labels = array();
		foreach ( array_keys( $by_day ) as $d ) {
			$day_labels[ $d ] = date_i18n( 'D j/m/Y', strtotime( $d . ' 12:00:00' ) ) . ( isset( $marked[ $d ] ) ? ' ●' : '' );
		}
		consensus_stats_table( $by_day, $day_labels );
		?>

		<h2 id="consensus-timeline"><?php echo esc_html( consensus_t( 'timeline' ) ); ?></h2>
		<?php consensus_stats_timeline( $events, $base, $keep, $from, $to ); ?>
	</div>
	<?php
}

function consensus_stats_table( $groups, $labels ) {
	if ( ! $groups ) {
		echo '<p>' . esc_html( consensus_t( 'none' ) ) . '</p>';
		return;
	}
	printf(
		'<table class="widefat striped"><thead><tr><th></th><th>%s</th><th>%s</th><th style="width:30%%"></th><th>%s</th><th>%s</th></tr></thead><tbody>',
		esc_html( consensus_t( 'decisions' ) ),
		esc_html( consensus_t( 'accept' ) ),
		esc_html( consensus_t( 'ana' ) ),
		esc_html( consensus_t( 'mkt' ) )
	);
	foreach ( $labels as $k => $label ) {
		if ( empty( $groups[ $k ] ) ) {
			continue;
		}
		$a = consensus_agg( $groups[ $k ] );
		$p = consensus_pct( $a['all'], $a['n'] );
		printf(
			'<tr><th>%s</th><td>%s</td><td><strong>%s %%</strong> <span style="color:oklch(55%% 0.01 260)">± %s</span></td><td><div class="bar"><span style="width:%s%%"></span></div></td><td>%s %%</td><td>%s %%</td></tr>',
			esc_html( $label ),
			esc_html( number_format_i18n( $a['n'] ) ),
			esc_html( $p ),
			esc_html( consensus_margin( $a['all'], $a['n'] ) ),
			esc_attr( $p ),
			esc_html( consensus_pct( $a['ana'], $a['n'] ) ),
			esc_html( consensus_pct( $a['mkt'], $a['n'] ) )
		);
	}
	echo '</tbody></table>';
}

/** Link alla pagina statistiche con i filtri correnti e altri parametri. */
function consensus_stats_url( $base, $args ) {
	return add_query_arg( array_filter( $args, function ( $v ) { return '' !== $v && null !== $v; } ), $base );
}

/* Grafico: % "accetta tutto" per giorno (o settimana), decisioni in grigio, modifiche tratteggiate. */
function consensus_stats_chart( $rows, $from, $to, $events, $base, $keep ) {
	$tz      = wp_timezone();
	$start   = ( new DateTime( $from . ' 00:00:00', $tz ) )->getTimestamp();
	$end     = ( new DateTime( $to . ' 00:00:00', $tz ) )->modify( '+1 day' )->getTimestamp();
	$weekly  = ( $end - $start ) / DAY_IN_SECONDS > 92;
	$buckets = array();
	$d       = new DateTime( $from . ' 00:00:00', $tz );
	if ( $weekly ) {
		$d->modify( 'monday this week' );
	}
	while ( $d->getTimestamp() < $end ) {
		$s0 = $d->getTimestamp();
		$d->modify( $weekly ? '+7 days' : '+1 day' );
		$buckets[] = array( 's' => max( $s0, $start ), 'e' => min( $d->getTimestamp(), $end ), 'rows' => array() );
	}
	$starts = wp_list_pluck( $buckets, 's' );
	foreach ( $rows as $r ) {
		// Ricerca binaria del periodo che contiene la decisione.
		$lo = 0;
		$hi = count( $starts ) - 1;
		while ( $lo < $hi ) {
			$mid = (int) ceil( ( $lo + $hi ) / 2 );
			if ( $starts[ $mid ] <= $r->ts ) {
				$lo = $mid;
			} else {
				$hi = $mid - 1;
			}
		}
		if ( $r->ts >= $buckets[ $lo ]['s'] && $r->ts < $buckets[ $lo ]['e'] ) {
			$buckets[ $lo ]['rows'][] = $r;
		}
	}
	if ( ! $rows ) {
		echo '<p>' . esc_html( consensus_t( 'none' ) ) . '</p>';
	}
	$W    = 1000;
	$H    = 250;
	$L    = 44;
	$R    = 14;
	$T    = 26;
	$B    = 30;
	$pw   = $W - $L - $R;
	$ph   = $H - $T - $B;
	$x    = function ( $ts ) use ( $start, $end, $L, $pw ) { return round( $L + ( $ts - $start ) / max( 1, $end - $start ) * $pw, 1 ); };
	$y    = function ( $p ) use ( $T, $ph ) { return round( $T + ( 1 - $p / 100 ) * $ph, 1 ); };
	$maxn = 1;
	foreach ( $buckets as $b ) {
		$maxn = max( $maxn, count( $b['rows'] ) );
	}
	$svg = '';
	foreach ( array( 0, 25, 50, 75, 100 ) as $g ) {
		$svg .= sprintf( '<line x1="%s" x2="%s" y1="%s" y2="%s" class="g"/><text x="%s" y="%s" class="ax" text-anchor="end">%s%%</text>', $L, $W - $R, $y( $g ), $y( $g ), $L - 6, $y( $g ) + 4, $g );
	}
	$pts  = array();
	$dots = '';
	$step = max( 1, (int) ceil( count( $buckets ) / 8 ) );
	foreach ( $buckets as $i => $b ) {
		$n  = count( $b['rows'] );
		$x0 = $x( $b['s'] );
		$x1 = $x( $b['e'] );
		$cx = round( ( $x0 + $x1 ) / 2, 1 );
		if ( $n ) {
			$a  = consensus_agg( $b['rows'] );
			$p  = consensus_pct( $a['all'], $n );
			$bh = round( $n / $maxn * $ph * 0.35, 1 );
			$svg   .= sprintf( '<rect x="%s" y="%s" width="%s" height="%s" class="b"/>', round( $x0 + ( $x1 - $x0 ) * 0.15, 1 ), $T + $ph - $bh, max( 1, round( ( $x1 - $x0 ) * 0.7, 1 ) ), $bh );
			$pts[]  = $cx . ',' . $y( $p );
			$dots  .= sprintf(
				'<circle cx="%s" cy="%s" r="3.5" class="d" fill-opacity="%s"><title>%s: %s %% · %s %s</title></circle>',
				$cx,
				$y( $p ),
				round( 0.35 + 0.65 * min( 1, $n / max( 1, $maxn * 0.5 ) ), 2 ),
				esc_attr( wp_date( $weekly ? 'j/m/Y' : 'D j/m/Y', $b['s'] ) ),
				esc_attr( $p ),
				esc_attr( number_format_i18n( $n ) ),
				esc_attr( strtolower( consensus_t( 'decisions' ) ) )
			);
		}
		if ( 0 === $i % $step ) {
			$svg .= sprintf( '<text x="%s" y="%s" class="ax" text-anchor="middle">%s</text>', $cx, $H - 8, esc_html( wp_date( 'j/m', $b['s'] ) ) );
		}
	}
	if ( $pts ) {
		$svg .= '<polyline points="' . esc_attr( implode( ' ', $pts ) ) . '" class="l"/>' . $dots;
	}
	foreach ( $events as $k => $e ) {
		if ( $e['ts'] < $start || $e['ts'] >= $end ) {
			continue;
		}
		$ex   = $x( $e['ts'] );
		$href = consensus_stats_url( $base, $keep + array( 'from' => $from, 'to' => $to, 'cmp' => $e['id'] ) ) . '#consensus-compare';
		$svg .= sprintf(
			'<a href="%s"><title>%s · %s</title><line x1="%s" x2="%s" y1="%s" y2="%s" class="e"/><circle cx="%s" cy="12" r="10" class="ec"/><text x="%s" y="16" class="et" text-anchor="middle">%s</text></a>',
			esc_url( $href ),
			esc_attr( wp_date( 'j/m/Y H:i', $e['ts'] ) ),
			esc_attr( $e['text'] ),
			$ex, $ex, 22, $T + $ph,
			$ex, $ex,
			$k + 1
		);
	}
	?>
	<style>
		.consensus-cs .chart{background:oklch(100% 0 0);border:1px solid oklch(90% 0.005 260);border-radius:12px;padding:10px 10px 4px;max-width:1100px}
		.consensus-cs .chart svg{width:100%;height:auto;display:block;overflow:visible}
		.consensus-cs .chart .g{stroke:oklch(93% 0.005 260)}
		.consensus-cs .chart .ax{font-size:11px;fill:oklch(50% 0.012 267)}
		.consensus-cs .chart .b{fill:oklch(91% 0.008 260)}
		.consensus-cs .chart .l{fill:none;stroke:oklch(55% 0.15 255);stroke-width:2;stroke-linejoin:round}
		.consensus-cs .chart .d{fill:oklch(55% 0.15 255)}
		.consensus-cs .chart .e{stroke:oklch(60% 0.16 35);stroke-width:1.5;stroke-dasharray:5 4}
		.consensus-cs .chart .ec{fill:oklch(60% 0.16 35)}
		.consensus-cs .chart .et{font-size:11px;font-weight:700;fill:oklch(99% 0 0)}
		.consensus-cs .chart a:hover .e{stroke-width:3}
		.consensus-cs .hint{color:oklch(50% 0.012 267);margin:6px 2px 0}
	</style>
	<div class="chart">
		<svg viewBox="0 0 <?php echo (int) $W; ?> <?php echo (int) $H; ?>" role="img" aria-label="<?php echo esc_attr( consensus_t( 'trend' ) ); ?>"><?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput -- costruito ed escapato sopra ?></svg>
	</div>
	<p class="hint"><?php echo esc_html( sprintf( consensus_t( 'chart_hint' ), consensus_t( $weekly ? 'weekly' : 'daily' ) ) ); ?></p>
	<?php
}

/** Durata leggibile: giorni (con un decimale) o ore. */
function consensus_duration( $sec ) {
	if ( $sec >= DAY_IN_SECONDS ) {
		$d = round( $sec / DAY_IN_SECONDS, 1 );
		return sprintf( consensus_t( 'ndays' ), number_format_i18n( $d, floor( $d ) == $d ? 0 : 1 ) ); // phpcs:ignore Universal.Operators.StrictComparisons
	}
	return sprintf( consensus_t( 'hours' ), number_format_i18n( max( 1, round( $sec / HOUR_IN_SECONDS ) ) ) );
}

/* Confronto: stessa durata prima e dopo una modifica, all'ora esatta, con i filtri della pagina. */
function consensus_stats_compare( $events, $dev, $lang, $match_dev, $match_lang, $from, $to ) {
	if ( ! $events ) {
		echo '<p>' . esc_html( consensus_t( 'no_events' ) ) . '</p>';
		return;
	}
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	$ids = wp_list_pluck( $events, 'id' );
	$cmp = isset( $_GET['cmp'] ) && in_array( $_GET['cmp'], $ids, true ) ? sanitize_key( $_GET['cmp'] ) : end( $ids );
	$win = isset( $_GET['win'] ) && in_array( (int) $_GET['win'], array( 7, 14, 28 ), true ) ? (int) $_GET['win'] : 14;
	// phpcs:enable
	$idx = array_search( $cmp, $ids, true );
	$ev  = $events[ $idx ];
	?>
	<form class="f" method="get" action="<?php echo esc_url( admin_url( 'tools.php' ) ); ?>#consensus-compare">
		<input type="hidden" name="page" value="consensus-stats">
		<?php foreach ( array( 'from' => $from, 'to' => $to, 'device' => $dev, 'lang' => $lang ) as $k => $v ) : ?>
			<?php if ( '' !== $v ) : ?><input type="hidden" name="<?php echo esc_attr( $k ); ?>" value="<?php echo esc_attr( $v ); ?>"><?php endif; ?>
		<?php endforeach; ?>
		<label><?php echo esc_html( consensus_t( 'change' ) ); ?>
			<select name="cmp">
				<?php foreach ( array_reverse( $events, true ) as $k => $e ) : ?>
					<option value="<?php echo esc_attr( $e['id'] ); ?>" <?php selected( $cmp, $e['id'] ); ?>><?php echo esc_html( ( $k + 1 ) . '. ' . wp_date( 'j/m/Y', $e['ts'] ) . ' · ' . wp_html_excerpt( $e['text'], 80, '…' ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label><?php echo esc_html( consensus_t( 'window' ) ); ?>
			<select name="win">
				<?php foreach ( array( 7, 14, 28 ) as $w ) : ?>
					<option value="<?php echo (int) $w; ?>" <?php selected( $win, $w ); ?>><?php echo esc_html( sprintf( consensus_t( 'ndays' ), $w ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<?php submit_button( consensus_t( 'go' ), 'secondary', '', false ); ?>
	</form>
	<?php
	$t   = $ev['ts'];
	$len = min( $win * DAY_IN_SECONDS, time() - $t );
	if ( $len < HOUR_IN_SECONDS ) {
		echo '<p>' . esc_html( consensus_t( 'future' ) ) . '</p>';
		return;
	}
	$keep   = function ( $rows ) use ( $match_dev, $match_lang ) {
		return array_filter( $rows, function ( $r ) use ( $match_dev, $match_lang ) { return $match_dev( $r ) && $match_lang( $r ); } );
	};
	$before = consensus_agg( $keep( consensus_first_rows_ts( $t - $len, $t - 1 ) ) );
	$after  = consensus_agg( $keep( consensus_first_rows_ts( $t, $t + $len ) ) );
	$dur    = consensus_duration( $len );
	$others = array();
	foreach ( $events as $k => $e ) {
		if ( $e['id'] !== $cmp && $e['ts'] >= $t - $len && $e['ts'] <= $t + $len ) {
			$others[] = ( $k + 1 ) . '. ' . wp_date( 'j/m', $e['ts'] ) . ' ' . wp_html_excerpt( $e['text'], 60, '…' );
		}
	}
	?>
	<p><strong><?php echo esc_html( ( $idx + 1 ) . '. ' . wp_date( 'j/m/Y H:i', $t ) . ( $ev['approx'] ? ' (' . consensus_t( 'approx' ) . ')' : '' ) . ' · ' . $ev['text'] ); ?></strong></p>
	<p><?php echo esc_html( $len < $win * DAY_IN_SECONDS ? sprintf( consensus_t( 'partial' ), $dur ) : sprintf( consensus_t( 'equal' ), $dur ) ); ?></p>
	<?php if ( $others ) : ?>
		<div class="note"><?php echo esc_html( sprintf( consensus_t( 'overlap' ), implode( '; ', $others ) ) ); ?></div>
	<?php endif; ?>
	<?php
	if ( ! $before['n'] || ! $after['n'] ) {
		echo '<p>' . esc_html( consensus_t( 'nodata_cmp' ) ) . '</p>';
		return;
	}
	$pb   = consensus_pct( $before['all'], $before['n'] );
	$pa   = consensus_pct( $after['all'], $after['n'] );
	$diff = round( $pa - $pb, 1 );
	$marg = round( sqrt( pow( consensus_margin( $before['all'], $before['n'] ), 2 ) + pow( consensus_margin( $after['all'], $after['n'] ), 2 ) ), 1 );
	$sig  = abs( $diff ) >= $marg && $marg > 0;
	$rows = array(
		'rej' => 'rej',
		'cus' => 'cus',
		'ana' => 'ana',
		'mkt' => 'mkt',
	);
	$sign = function ( $v ) { return ( $v > 0 ? '+' : '' ) . number_format_i18n( $v, 1 ); };
	?>
	<table class="widefat striped cmp" style="max-width:760px">
		<thead><tr><th></th><th><?php echo esc_html( consensus_t( 'before_c' ) ); ?></th><th><?php echo esc_html( consensus_t( 'after_c' ) ); ?></th><th><?php echo esc_html( consensus_t( 'diff' ) ); ?></th></tr></thead>
		<tbody>
			<tr><th><?php echo esc_html( consensus_t( 'decisions' ) ); ?></th><td><?php echo esc_html( number_format_i18n( $before['n'] ) ); ?></td><td><?php echo esc_html( number_format_i18n( $after['n'] ) ); ?></td><td></td></tr>
			<tr>
				<th><?php echo esc_html( consensus_t( 'rate' ) ); ?></th>
				<td><strong><?php echo esc_html( $pb ); ?> %</strong> <span class="mg">± <?php echo esc_html( consensus_margin( $before['all'], $before['n'] ) ); ?></span></td>
				<td><strong><?php echo esc_html( $pa ); ?> %</strong> <span class="mg">± <?php echo esc_html( consensus_margin( $after['all'], $after['n'] ) ); ?></span></td>
				<td><strong class="<?php echo $sig ? ( $diff > 0 ? 'up' : 'down' ) : ''; ?>"><?php echo esc_html( $sign( $diff ) . ' ' . consensus_t( 'points' ) ); ?></strong></td>
			</tr>
			<?php foreach ( $rows as $k ) : $vb = consensus_pct( $before[ $k ], $before['n'] ); $va = consensus_pct( $after[ $k ], $after['n'] ); ?>
				<tr><th><?php echo esc_html( consensus_t( $k ) ); ?></th><td><?php echo esc_html( $vb ); ?> %</td><td><?php echo esc_html( $va ); ?> %</td><td><?php echo esc_html( $sign( round( $va - $vb, 1 ) ) ); ?></td></tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<div class="note verdict"><?php echo esc_html( sprintf( $sig ? consensus_t( $diff > 0 ? 'v_up' : 'v_down' ) : consensus_t( 'v_noise' ), $marg ) ); ?></div>
	<style>
		.consensus-cs .cmp .mg{color:oklch(55% 0.01 260)}
		.consensus-cs .up{color:oklch(48% 0.13 150)}
		.consensus-cs .down{color:oklch(52% 0.17 28)}
		.consensus-cs .verdict{max-width:736px}
	</style>
	<?php
}

/* Linea del tempo: dalla più recente, numerata come nel grafico. */
function consensus_stats_timeline( $events, $base, $keep, $from, $to ) {
	if ( ! $events ) {
		echo '<p>' . esc_html( consensus_t( 'no_events' ) ) . '</p>';
		return;
	}
	?>
	<style>
		.consensus-cs .tl{list-style:none;margin:8px 0 0;padding:0 0 0 14px;border-left:2px solid oklch(88% 0.01 260);max-width:900px}
		.consensus-cs .tl li{position:relative;margin:0 0 14px;padding-left:22px}
		.consensus-cs .tl .num{position:absolute;left:-26px;top:-1px;width:22px;height:22px;border-radius:50%;background:oklch(60% 0.16 35);color:oklch(99% 0 0);font-size:11px;font-weight:700;display:grid;place-items:center}
		.consensus-cs .tl .when{font-weight:600}
		.consensus-cs .tl .tag{display:inline-block;margin:0 6px;padding:1px 8px;border-radius:999px;font-size:11px;background:oklch(95% 0.01 260);color:oklch(40% 0.012 267)}
		.consensus-cs .tl .act{margin-left:8px}
		.consensus-cs .tl .muted{color:oklch(55% 0.01 260)}
	</style>
	<ul class="tl">
		<?php foreach ( array_reverse( $events, true ) as $k => $e ) : ?>
			<li>
				<span class="num"><?php echo (int) ( $k + 1 ); ?></span>
				<span class="when"><?php echo esc_html( wp_date( 'note' === $e['type'] ? 'j/m/Y' : 'j/m/Y H:i', $e['ts'] ) ); ?></span>
				<?php if ( $e['approx'] ) : ?><span class="muted">(<?php echo esc_html( consensus_t( 'approx' ) ); ?>)</span><?php endif; ?>
				<span class="tag"><?php echo esc_html( consensus_t( 't_' . $e['type'] ) ); ?></span>
				<?php echo esc_html( $e['text'] ); ?>
				<a class="act" href="<?php echo esc_url( consensus_stats_url( $base, $keep + array( 'from' => $from, 'to' => $to, 'cmp' => $e['id'] ) ) . '#consensus-compare' ); ?>"><?php echo esc_html( consensus_t( 'go' ) ); ?></a>
				<?php if ( $e['auto'] && current_user_can( 'manage_options' ) ) : ?>
					<a class="act muted" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=consensus_timeline_hide&id=' . rawurlencode( $e['id'] ) ), 'consensus_timeline_hide_' . $e['id'] ) ); ?>"><?php echo esc_html( consensus_t( 'hide' ) ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
}

/* Widget in bacheca: ultimi 7 giorni contro i 7 precedenti. */
add_action( 'wp_dashboard_setup', function () {
	if ( current_user_can( consensus_stats_cap() ) && 'off' !== consensus_mode() ) {
		wp_add_dashboard_widget( 'consensus_widget', consensus_t( 'widget' ), 'consensus_dashboard_widget' );
	}
} );

function consensus_dashboard_widget() {
	$now  = new DateTime( 'now', wp_timezone() );
	$cur  = consensus_first_rows( ( clone $now )->modify( '-6 days' )->format( 'Y-m-d' ), $now->format( 'Y-m-d' ) );
	$prev = consensus_first_rows( ( clone $now )->modify( '-13 days' )->format( 'Y-m-d' ), ( clone $now )->modify( '-7 days' )->format( 'Y-m-d' ) );
	$c    = consensus_agg( $cur );
	$p    = consensus_agg( $prev );
	$cp   = consensus_pct( $c['all'], $c['n'] );
	$pp   = consensus_pct( $p['all'], $p['n'] );
	$diff = round( $cp - $pp, 1 );
	$marg = round( sqrt( pow( consensus_margin( $c['all'], $c['n'] ), 2 ) + pow( consensus_margin( $p['all'], $p['n'] ), 2 ) ), 1 );

	$by_dev = array();
	foreach ( $cur as $r ) {
		$by_dev[ $r->dev ][] = $r;
	}
	?>
	<style>
		#consensus_widget .top{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
		#consensus_widget .big{font-size:34px;font-weight:700;line-height:1;color:oklch(22% 0.01 260)}
		#consensus_widget .up{color:oklch(48% 0.13 150)}
		#consensus_widget .down{color:oklch(52% 0.17 28)}
		#consensus_widget .muted{color:oklch(50% 0.012 267)}
		#consensus_widget table{width:100%;border-collapse:collapse;margin-top:12px}
		#consensus_widget td{padding:4px 0;vertical-align:middle}
		#consensus_widget .bar{height:8px;border-radius:4px;background:oklch(93% 0.01 260);position:relative}
		#consensus_widget .bar span{position:absolute;inset:0 auto 0 0;border-radius:4px;background:oklch(62% 0.13 255)}
	</style>
	<?php if ( ! $c['n'] ) : ?>
		<p><?php echo esc_html( consensus_t( 'none7' ) ); ?></p>
	<?php else : ?>
		<div class="top">
			<span class="big"><?php echo esc_html( $cp ); ?> %</span>
			<span><?php echo esc_html( sprintf( consensus_t( 'w_line' ), number_format_i18n( $c['n'] ) ) ); ?></span>
		</div>
		<?php if ( $p['n'] ) : ?>
			<p>
				<span class="<?php echo $diff > 0 ? 'up' : ( $diff < 0 ? 'down' : '' ); ?>"><strong><?php echo esc_html( ( $diff > 0 ? '+' : '' ) . $diff . ' ' . consensus_t( 'points' ) ); ?></strong></span>
				<?php echo esc_html( sprintf( consensus_t( 'w_vs' ), $pp, number_format_i18n( $p['n'] ) ) ); ?>
				<span class="muted"><?php echo esc_html( sprintf( abs( $diff ) < $marg ? consensus_t( 'w_noise' ) : consensus_t( 'w_sig' ), $marg ) ); ?></span>
			</p>
		<?php endif; ?>
		<table>
			<?php foreach ( consensus_device_labels() as $k => $label ) : ?>
				<?php if ( empty( $by_dev[ $k ] ) ) { continue; } ?>
				<?php $a = consensus_agg( $by_dev[ $k ] ); $pc = consensus_pct( $a['all'], $a['n'] ); ?>
				<tr>
					<td style="width:28%"><?php echo esc_html( $label ); ?></td>
					<td style="width:44%"><div class="bar"><span style="width:<?php echo esc_attr( $pc ); ?>%"></span></div></td>
					<td style="text-align:right"><strong><?php echo esc_html( $pc ); ?> %</strong> <span class="muted">(<?php echo esc_html( $a['n'] ); ?>)</span></td>
				</tr>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>
	<?php $ev = consensus_timeline(); if ( $ev ) : $last = end( $ev ); ?>
		<p class="muted"><?php echo esc_html( sprintf( consensus_t( 'w_last' ), $last['text'], wp_date( 'j/m/Y', $last['ts'] ) ) ); ?>
			<a href="<?php echo esc_url( add_query_arg( 'cmp', $last['id'], admin_url( 'tools.php?page=consensus-stats' ) ) . '#consensus-compare' ); ?>"><?php echo esc_html( consensus_t( 'go' ) ); ?></a></p>
	<?php endif; ?>
	<p style="margin-bottom:0"><a href="<?php echo esc_url( admin_url( 'tools.php?page=consensus-stats' ) ); ?>"><?php echo esc_html( consensus_t( 'details' ) ); ?></a></p>
	<?php
}
