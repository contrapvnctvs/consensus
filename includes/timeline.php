<?php
/**
 * Linea del tempo delle modifiche al banner.
 *
 * Si registrano da sole:
 * - gli aggiornamenti del plugin che cambiano il banner (consensus_release_notes);
 * - i salvataggi delle impostazioni che toccano il banner (testi, colori, layout, modalità…),
 *   accorpando i salvataggi fatti a meno di 30 minuti l'uno dall'altro.
 * Si aggiungono le note scritte a mano nelle impostazioni (AAAA-MM-GG | testo).
 * Le statistiche usano la linea del tempo per il grafico e per il confronto prima/dopo.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Rilasci che cambiano ciò che il visitatore vede o sceglie. Solo questi finiscono
 * nella linea del tempo. 'date' (UTC) serve quando si ricostruisce lo storico
 * di un sito che registrava consensi già prima di questo registro.
 */
function consensus_release_notes() {
	return array(
		'1.0.9' => array(
			'date' => '2026-12-18 10:20:00',
			'it'   => 'Accetta spostato a destra, Rifiuta a sinistra',
			'ca'   => 'Accepta a la dreta, Rebutja a l\'esquerra',
			'es'   => 'Aceptar a la derecha, Rechazar a la izquierda',
			'fr'   => 'Accepter à droite, Refuser à gauche',
			'en'   => 'Accept moved to the right, Reject to the left',
		),
	);
}

/** Impostazioni che cambiano il banner => etichetta. Le altre (regole di blocco, note…) non contano. */
function consensus_timeline_fields() {
	return array(
		'mode'              => 'f_mode',
		'revision'          => 'f_revision',
		'languages'         => 'f_languages',
		'default_lang'      => 'f_languages',
		'texts'             => 'f_texts',
		'urls'              => 'f_urls',
		'layout'            => 'f_layout',
		'position'          => 'f_layout',
		'block_interaction' => 'f_block',
		'colors'            => 'f_colors',
		'font'              => 'f_font',
		'custom_css'        => 'f_css',
	);
}

function consensus_timeline_raw() {
	$list = get_option( 'consensus_timeline', array() );
	return is_array( $list ) ? array_values( $list ) : array();
}

function consensus_timeline_save( $list ) {
	usort( $list, function ( $a, $b ) { return strcmp( $a['t'], $b['t'] ); } );
	update_option( 'consensus_timeline', array_slice( array_values( $list ), -300 ), false );
}

/* Aggiornamento del plugin: si annotano i rilasci che cambiano il banner. */
add_action( 'plugins_loaded', function () {
	$seen = (string) get_option( 'consensus_version_seen', '' );
	if ( CONSENSUS_VERSION === $seen ) {
		return;
	}
	update_option( 'consensus_version_seen', CONSENSUS_VERSION, true );
	global $wpdb;
	$list = consensus_timeline_raw();
	$have = wp_list_pluck( wp_list_filter( $list, array( 'type' => 'version' ) ), 'v' );
	$now  = current_time( 'mysql', true );
	$add  = false;
	foreach ( consensus_release_notes() as $v => $note ) {
		if ( in_array( $v, $have, true ) || version_compare( $v, CONSENSUS_VERSION, '>' ) ) {
			continue;
		}
		if ( '' === $seen ) {
			// Prima volta con il registro: si ricostruisce un rilascio passato solo se il sito
			// registrava già consensi prima di quella data (i siti attivi sono stati aggiornati quel giorno).
			$t     = consensus_table();
			$older = $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$t} WHERE created_at < %s LIMIT 1", $note['date'] ) ); // phpcs:ignore
			if ( $older ) {
				$list[] = array( 'type' => 'version', 'v' => $v, 't' => $note['date'], 'approx' => 1 );
				$add    = true;
			}
		} elseif ( version_compare( $v, $seen, '>' ) ) {
			$list[] = array( 'type' => 'version', 'v' => $v, 't' => $now );
			$add    = true;
		}
	}
	if ( $add ) {
		consensus_timeline_save( $list );
	}
}, 20 );

/* Salvataggio delle impostazioni (anche da importazione JSON). */
add_action( 'update_option_consensus_settings', function ( $old, $new ) {
	$old     = (array) $old;
	$new     = (array) $new;
	$changed = array();
	foreach ( array_keys( consensus_timeline_fields() ) as $k ) {
		if ( wp_json_encode( $old[ $k ] ?? null ) !== wp_json_encode( $new[ $k ] ?? null ) ) {
			$changed[] = $k;
		}
	}
	if ( ! $changed ) {
		return;
	}
	$list  = consensus_timeline_raw();
	$now   = current_time( 'mysql', true );
	$entry = array( 'type' => 'settings', 't' => $now, 'fields' => $changed );
	if ( isset( $old['mode'], $new['mode'] ) && $old['mode'] !== $new['mode'] ) {
		$entry['mode'] = array( $old['mode'], $new['mode'] );
	}
	// Più salvataggi di fila sono una sola modifica: vale l'ora dell'ultimo.
	$i = count( $list ) - 1;
	if ( $i >= 0 && 'settings' === $list[ $i ]['type'] && strtotime( $now . ' UTC' ) - strtotime( $list[ $i ]['t'] . ' UTC' ) < 1800 ) {
		$entry['fields'] = array_values( array_unique( array_merge( (array) $list[ $i ]['fields'], $changed ) ) );
		if ( isset( $list[ $i ]['mode'] ) ) {
			$entry['mode'] = isset( $entry['mode'] ) ? array( $list[ $i ]['mode'][0], $entry['mode'][1] ) : $list[ $i ]['mode'];
		}
		$list[ $i ] = $entry;
	} else {
		$list[] = $entry;
	}
	consensus_timeline_save( $list );
}, 10, 2 );

/* Nascondere una voce registrata in automatico (es. un salvataggio di prova). */
add_action( 'admin_post_consensus_timeline_hide', function () {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( '', 403 );
	}
	$id = isset( $_GET['id'] ) ? sanitize_text_field( wp_unslash( $_GET['id'] ) ) : '';
	check_admin_referer( 'consensus_timeline_hide_' . $id );
	$list = array_filter( consensus_timeline_raw(), function ( $e ) use ( $id ) { return consensus_timeline_id( $e ) !== $id; } );
	consensus_timeline_save( $list );
	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'tools.php?page=consensus-stats' ) );
	exit;
} );

function consensus_timeline_id( $e ) {
	return substr( $e['type'], 0, 1 ) . strtotime( $e['t'] . ' UTC' );
}

function consensus_admin_lang() {
	$l = strtolower( substr( (string) ( function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale() ), 0, 2 ) );
	return in_array( $l, array( 'it', 'ca', 'es', 'fr', 'en' ), true ) ? $l : 'en';
}

/**
 * Linea del tempo completa, dalla più vecchia:
 * array( id, ts (unix), type: version|settings|note, text, approx, auto ).
 */
function consensus_timeline() {
	$lang  = consensus_admin_lang();
	$notes = consensus_release_notes();
	$out   = array();
	foreach ( consensus_timeline_raw() as $e ) {
		if ( 'version' === $e['type'] ) {
			$n    = $notes[ $e['v'] ] ?? array();
			$text = 'Consensus ' . $e['v'] . ( isset( $n[ $lang ] ) ? ': ' . $n[ $lang ] : '' );
		} else {
			$labels = array();
			foreach ( (array) $e['fields'] as $f ) {
				$key = consensus_timeline_fields()[ $f ] ?? '';
				if ( $key ) {
					$labels[ $key ] = consensus_t( $key );
				}
			}
			$text = consensus_t( 'settings_ch' ) . ': ' . implode( ', ', $labels );
			if ( ! empty( $e['mode'] ) ) {
				$text .= ' (' . consensus_t( 'mode_' . $e['mode'][0] ) . ' → ' . consensus_t( 'mode_' . $e['mode'][1] ) . ')';
			}
		}
		$out[] = array(
			'id'     => consensus_timeline_id( $e ),
			'ts'     => strtotime( $e['t'] . ' UTC' ),
			'type'   => $e['type'],
			'text'   => $text,
			'approx' => ! empty( $e['approx'] ),
			'auto'   => true,
		);
	}
	foreach ( consensus_notes() as $d => $txt ) {
		$out[] = array(
			'id'     => 'n' . str_replace( '-', '', $d ),
			'ts'     => ( new DateTime( $d . ' 00:00:00', wp_timezone() ) )->getTimestamp(),
			'type'   => 'note',
			'text'   => $txt,
			'approx' => false,
			'auto'   => false,
		);
	}
	usort( $out, function ( $a, $b ) { return $a['ts'] - $b['ts']; } );
	return $out;
}

/** Testi dell'interfaccia per grafico, confronto e linea del tempo (uniti a consensus_t). */
function consensus_timeline_strings() {
	return array(
		'it' => array(
			'timeline' => 'Linea del tempo delle modifiche', 'trend' => 'Andamento', 'compare' => 'Confronto prima e dopo una modifica',
			'change' => 'Modifica', 'window' => 'Finestra', 'ndays' => '%s giorni', 'go' => 'Confronta', 'before_c' => 'Prima', 'after_c' => 'Dopo', 'diff' => 'Differenza',
			'equal' => 'Stessa durata prima e dopo la modifica, all\'ora esatta: %1$s prima e %1$s dopo. Valgono i filtri di dispositivo e lingua scelti sopra.',
			'partial' => 'Dalla modifica sono passati solo %s: si confronta la stessa durata prima. Sotto i 7 giorni il risultato dipende anche dai giorni della settimana.',
			'overlap' => 'Nelle finestre cadono anche altre modifiche (%s): la differenza non si può attribuire a una sola.',
			'v_noise' => 'Differenza dentro il margine di errore (± %s punti): per ora nessuna prova di un effetto.',
			'v_up' => 'Accettazione più alta dopo la modifica, oltre il margine di errore (± %s punti).',
			'v_down' => 'Accettazione più bassa dopo la modifica, oltre il margine di errore (± %s punti).',
			'nodata_cmp' => 'Servono decisioni sia prima sia dopo la modifica per confrontare.', 'future' => 'La modifica è appena avvenuta: non ci sono ancora dati dopo.',
			'no_events' => 'Nessuna modifica registrata. Da ora compaiono da sole (aggiornamenti del plugin che cambiano il banner e impostazioni salvate); quelle passate si aggiungono nelle note delle impostazioni.',
			'approx' => 'ora approssimata', 'hide' => 'Nascondi', 'settings_ch' => 'Impostazioni cambiate', 't_version' => 'Aggiornamento', 't_settings' => 'Impostazioni', 't_note' => 'Nota',
			'weekly' => 'per settimana', 'daily' => 'per giorno', 'hours' => '%s ore',
			'chart_hint' => 'Linea: %% che accetta tutto (%s). Barre grigie: numero di decisioni. Linee tratteggiate: modifiche, clic per confrontare.',
			'w_last' => 'Ultima modifica: %1$s, il %2$s.',
			'f_mode' => 'modalità', 'f_revision' => 'revisione', 'f_languages' => 'lingue', 'f_texts' => 'testi', 'f_urls' => 'link legali', 'f_layout' => 'layout e posizione', 'f_block' => 'blocco della pagina', 'f_colors' => 'colori', 'f_font' => 'font', 'f_css' => 'CSS',
			'mode_off' => 'spento', 'mode_test' => 'prova', 'mode_live' => 'attivo',
		),
		'ca' => array(
			'timeline' => 'Línia de temps dels canvis', 'trend' => 'Evolució', 'compare' => 'Comparació abans i després d\'un canvi',
			'change' => 'Canvi', 'window' => 'Finestra', 'ndays' => '%s dies', 'go' => 'Compara', 'before_c' => 'Abans', 'after_c' => 'Després', 'diff' => 'Diferència',
			'equal' => 'Mateixa durada abans i després del canvi, a l\'hora exacta: %1$s abans i %1$s després. Valen els filtres de dispositiu i idioma triats a dalt.',
			'partial' => 'Des del canvi només han passat %s: es compara la mateixa durada abans. Per sota de 7 dies el resultat també depèn dels dies de la setmana.',
			'overlap' => 'A les finestres també hi ha altres canvis (%s): la diferència no es pot atribuir a un de sol.',
			'v_noise' => 'Diferència dins del marge d\'error (± %s punts): de moment cap prova d\'un efecte.',
			'v_up' => 'Acceptació més alta després del canvi, per sobre del marge d\'error (± %s punts).',
			'v_down' => 'Acceptació més baixa després del canvi, per sobre del marge d\'error (± %s punts).',
			'nodata_cmp' => 'Calen decisions abans i després del canvi per comparar.', 'future' => 'El canvi és molt recent: encara no hi ha dades després.',
			'no_events' => 'Cap canvi registrat. A partir d\'ara apareixen sols (actualitzacions del plugin que canvien el banner i configuració desada); els passats s\'afegeixen a les notes de la configuració.',
			'approx' => 'hora aproximada', 'hide' => 'Amaga', 'settings_ch' => 'Configuració canviada', 't_version' => 'Actualització', 't_settings' => 'Configuració', 't_note' => 'Nota',
			'weekly' => 'per setmana', 'daily' => 'per dia', 'hours' => '%s hores',
			'chart_hint' => 'Línia: %% que ho accepta tot (%s). Barres grises: nombre de decisions. Línies discontínues: canvis, clic per comparar.',
			'w_last' => 'Últim canvi: %1$s, el %2$s.',
			'f_mode' => 'mode', 'f_revision' => 'revisió', 'f_languages' => 'idiomes', 'f_texts' => 'textos', 'f_urls' => 'enllaços legals', 'f_layout' => 'disseny i posició', 'f_block' => 'bloqueig de la pàgina', 'f_colors' => 'colors', 'f_font' => 'tipus de lletra', 'f_css' => 'CSS',
			'mode_off' => 'apagat', 'mode_test' => 'prova', 'mode_live' => 'actiu',
		),
		'es' => array(
			'timeline' => 'Línea de tiempo de los cambios', 'trend' => 'Evolución', 'compare' => 'Comparación antes y después de un cambio',
			'change' => 'Cambio', 'window' => 'Ventana', 'ndays' => '%s días', 'go' => 'Comparar', 'before_c' => 'Antes', 'after_c' => 'Después', 'diff' => 'Diferencia',
			'equal' => 'Misma duración antes y después del cambio, a la hora exacta: %1$s antes y %1$s después. Se aplican los filtros de dispositivo e idioma elegidos arriba.',
			'partial' => 'Desde el cambio solo han pasado %s: se compara la misma duración antes. Por debajo de 7 días el resultado depende también de los días de la semana.',
			'overlap' => 'En las ventanas hay también otros cambios (%s): la diferencia no se puede atribuir a uno solo.',
			'v_noise' => 'Diferencia dentro del margen de error (± %s puntos): por ahora ninguna prueba de un efecto.',
			'v_up' => 'Aceptación más alta después del cambio, por encima del margen de error (± %s puntos).',
			'v_down' => 'Aceptación más baja después del cambio, por encima del margen de error (± %s puntos).',
			'nodata_cmp' => 'Hacen falta decisiones antes y después del cambio para comparar.', 'future' => 'El cambio es muy reciente: aún no hay datos después.',
			'no_events' => 'Ningún cambio registrado. A partir de ahora aparecen solos (actualizaciones del plugin que cambian el banner y ajustes guardados); los pasados se añaden en las notas de los ajustes.',
			'approx' => 'hora aproximada', 'hide' => 'Ocultar', 'settings_ch' => 'Ajustes cambiados', 't_version' => 'Actualización', 't_settings' => 'Ajustes', 't_note' => 'Nota',
			'weekly' => 'por semana', 'daily' => 'por día', 'hours' => '%s horas',
			'chart_hint' => 'Línea: %% que acepta todo (%s). Barras grises: número de decisiones. Líneas discontinuas: cambios, clic para comparar.',
			'w_last' => 'Último cambio: %1$s, el %2$s.',
			'f_mode' => 'modo', 'f_revision' => 'revisión', 'f_languages' => 'idiomas', 'f_texts' => 'textos', 'f_urls' => 'enlaces legales', 'f_layout' => 'diseño y posición', 'f_block' => 'bloqueo de la página', 'f_colors' => 'colores', 'f_font' => 'fuente', 'f_css' => 'CSS',
			'mode_off' => 'apagado', 'mode_test' => 'prueba', 'mode_live' => 'activo',
		),
		'fr' => array(
			'timeline' => 'Chronologie des modifications', 'trend' => 'Évolution', 'compare' => 'Comparaison avant et après une modification',
			'change' => 'Modification', 'window' => 'Fenêtre', 'ndays' => '%s jours', 'go' => 'Comparer', 'before_c' => 'Avant', 'after_c' => 'Après', 'diff' => 'Écart',
			'equal' => 'Même durée avant et après la modification, à l\'heure exacte : %1$s avant et %1$s après. Les filtres d\'appareil et de langue choisis plus haut s\'appliquent.',
			'partial' => 'Depuis la modification, seulement %s : on compare la même durée avant. En dessous de 7 jours, le résultat dépend aussi des jours de la semaine.',
			'overlap' => 'D\'autres modifications tombent dans les fenêtres (%s) : l\'écart ne peut pas être attribué à une seule.',
			'v_noise' => 'Écart dans la marge d\'erreur (± %s points) : pas encore de preuve d\'un effet.',
			'v_up' => 'Acceptation plus élevée après la modification, au-delà de la marge d\'erreur (± %s points).',
			'v_down' => 'Acceptation plus basse après la modification, au-delà de la marge d\'erreur (± %s points).',
			'nodata_cmp' => 'Il faut des décisions avant et après la modification pour comparer.', 'future' => 'La modification est toute récente : pas encore de données après.',
			'no_events' => 'Aucune modification enregistrée. Désormais elles apparaissent seules (mises à jour de l\'extension qui changent le bandeau et réglages enregistrés) ; les anciennes s\'ajoutent dans les notes des réglages.',
			'approx' => 'heure approximative', 'hide' => 'Masquer', 'settings_ch' => 'Réglages modifiés', 't_version' => 'Mise à jour', 't_settings' => 'Réglages', 't_note' => 'Note',
			'weekly' => 'par semaine', 'daily' => 'par jour', 'hours' => '%s heures',
			'chart_hint' => 'Ligne : %% qui accepte tout (%s). Barres grises : nombre de décisions. Lignes pointillées : modifications, clic pour comparer.',
			'w_last' => 'Dernière modification : %1$s, le %2$s.',
			'f_mode' => 'mode', 'f_revision' => 'révision', 'f_languages' => 'langues', 'f_texts' => 'textes', 'f_urls' => 'liens légaux', 'f_layout' => 'mise en page et position', 'f_block' => 'blocage de la page', 'f_colors' => 'couleurs', 'f_font' => 'police', 'f_css' => 'CSS',
			'mode_off' => 'éteint', 'mode_test' => 'test', 'mode_live' => 'actif',
		),
		'en' => array(
			'timeline' => 'Timeline of changes', 'trend' => 'Trend', 'compare' => 'Before and after a change',
			'change' => 'Change', 'window' => 'Window', 'ndays' => '%s days', 'go' => 'Compare', 'before_c' => 'Before', 'after_c' => 'After', 'diff' => 'Difference',
			'equal' => 'Same length before and after the change, to the exact time: %1$s before and %1$s after. The device and language filters chosen above apply.',
			'partial' => 'Only %s have passed since the change: the same length before is compared. Under 7 days the result also depends on the days of the week.',
			'overlap' => 'Other changes also fall in the windows (%s): the difference cannot be attributed to just one.',
			'v_noise' => 'Difference within the margin of error (± %s points): no evidence of an effect yet.',
			'v_up' => 'Higher acceptance after the change, beyond the margin of error (± %s points).',
			'v_down' => 'Lower acceptance after the change, beyond the margin of error (± %s points).',
			'nodata_cmp' => 'Decisions both before and after the change are needed to compare.', 'future' => 'The change just happened: no data after it yet.',
			'no_events' => 'No changes recorded. From now on they appear by themselves (plugin updates that change the banner, saved settings); past ones can be added in the settings notes.',
			'approx' => 'approximate time', 'hide' => 'Hide', 'settings_ch' => 'Settings changed', 't_version' => 'Update', 't_settings' => 'Settings', 't_note' => 'Note',
			'weekly' => 'by week', 'daily' => 'by day', 'hours' => '%s hours',
			'chart_hint' => 'Line: %% accepting all (%s). Grey bars: number of decisions. Dashed lines: changes, click to compare.',
			'w_last' => 'Last change: %1$s, on %2$s.',
			'f_mode' => 'mode', 'f_revision' => 'revision', 'f_languages' => 'languages', 'f_texts' => 'texts', 'f_urls' => 'legal links', 'f_layout' => 'layout and position', 'f_block' => 'page blocking', 'f_colors' => 'colours', 'f_font' => 'font', 'f_css' => 'CSS',
			'mode_off' => 'off', 'mode_test' => 'test', 'mode_live' => 'live',
		),
	);
}
