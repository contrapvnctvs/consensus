<?php
/**
 * Testi del banner. Quelli qui sotto sono neutri e valgono per qualsiasi sito;
 * ogni sito li sostituisce dalle impostazioni (chiave per chiave, lingua per lingua).
 * Segnaposto: {cookies_url} e {privacy_url}.
 */

defined( 'ABSPATH' ) || exit;

/** Chiavi modificabili, con l'etichetta mostrata nelle impostazioni. */
function consensus_text_keys() {
	return array(
		'title'   => 'Banner · titolo',
		'desc'    => 'Banner · testo',
		'accept'  => 'Banner · pulsante Accetta',
		'reject'  => 'Banner · pulsante Rifiuta',
		'prefs'   => 'Banner · link Preferenze',
		'footer'  => 'Banner · piè di pagina',
		'pTitle'  => 'Preferenze · titolo',
		'pAccept' => 'Preferenze · Accetta tutto',
		'pReject' => 'Preferenze · Rifiuta tutto',
		'pSave'   => 'Preferenze · Salva',
		'close'   => 'Preferenze · Chiudi (etichetta accessibile)',
		'intro'   => 'Preferenze · introduzione',
		'necT'    => 'Necessari · titolo',
		'necD'    => 'Necessari · descrizione',
		'anaT'    => 'Statistiche · titolo',
		'anaD'    => 'Statistiche · descrizione',
		'mktT'    => 'Pubblicità · titolo',
		'mktD'    => 'Pubblicità · descrizione',
		'moreT'   => 'Altre informazioni · titolo',
		'moreD'   => 'Altre informazioni · testo',
		'reopen'  => 'Pulsante per riaprire (etichetta)',
		'link'    => 'Testo del link nel footer (shortcode)',
	);
}

function consensus_default_texts() {
	return array(
		'it' => array(
			'title'   => 'Possiamo usare i cookie?',
			'desc'    => 'Usiamo cookie di statistica e di pubblicità per capire come viene usato il sito e quali annunci funzionano. Se rifiuti, il sito funziona allo stesso modo.',
			'accept'  => 'Accetto',
			'reject'  => 'Rifiuto',
			'prefs'   => 'Scelgo io',
			'footer'  => '<a href="{cookies_url}">Cookie policy</a> · <a href="{privacy_url}">Privacy</a>',
			'pTitle'  => 'I tuoi cookie',
			'pAccept' => 'Accetta tutti',
			'pReject' => 'Rifiuta tutti',
			'pSave'   => 'Salva la mia scelta',
			'close'   => 'Chiudi',
			'intro'   => 'Decidi tu quali cookie accettare. Puoi cambiare idea in qualsiasi momento dal link «Cookie» in fondo alla pagina.',
			'necT'    => 'Necessari',
			'necD'    => 'Servono al funzionamento del sito e a ricordare questa scelta. Sempre attivi.',
			'anaT'    => 'Statistiche',
			'anaD'    => 'Ci dicono quante persone visitano il sito, da dove arrivano e cosa guardano, così possiamo migliorarlo (Google Analytics).',
			'mktT'    => 'Pubblicità',
			'mktD'    => 'Servono a misurare e personalizzare gli annunci (Google Ads, Meta).',
			'moreT'   => 'Altre informazioni',
			'moreD'   => 'Tutti i dettagli nella <a href="{cookies_url}">cookie policy</a> e nella <a href="{privacy_url}">privacy policy</a>.',
			'reopen'  => 'Cookie: cambia la tua scelta',
			'link'    => 'Cookie',
		),
		'en' => array(
			'title'   => 'Can we use cookies?',
			'desc'    => 'We use statistics and advertising cookies to understand how the site is used and which ads work. If you say no, the site works just the same.',
			'accept'  => 'Accept',
			'reject'  => 'Reject',
			'prefs'   => 'Let me choose',
			'footer'  => '<a href="{cookies_url}">Cookie policy</a> · <a href="{privacy_url}">Privacy</a>',
			'pTitle'  => 'Your cookies',
			'pAccept' => 'Accept all',
			'pReject' => 'Reject all',
			'pSave'   => 'Save my choice',
			'close'   => 'Close',
			'intro'   => 'You decide which cookies you accept. You can change your mind at any time via the "Cookies" link at the bottom of the page.',
			'necT'    => 'Essential',
			'necD'    => 'They make the site work and remember this choice. Always on.',
			'anaT'    => 'Statistics',
			'anaD'    => 'They tell us how many people visit the site, where they come from and what they look at, so we can improve it (Google Analytics).',
			'mktT'    => 'Advertising',
			'mktD'    => 'They are used to measure and personalise ads (Google Ads, Meta).',
			'moreT'   => 'More information',
			'moreD'   => 'All the details in our <a href="{cookies_url}">cookie policy</a> and <a href="{privacy_url}">privacy policy</a>.',
			'reopen'  => 'Cookies: change your choice',
			'link'    => 'Cookies',
		),
		'es' => array(
			'title'   => '¿Podemos usar cookies?',
			'desc'    => 'Usamos cookies de estadística y de publicidad para entender cómo se usa la web y qué anuncios funcionan. Si dices que no, la web funciona igual.',
			'accept'  => 'Aceptar',
			'reject'  => 'Rechazar',
			'prefs'   => 'Elijo yo',
			'footer'  => '<a href="{cookies_url}">Política de cookies</a> · <a href="{privacy_url}">Privacidad</a>',
			'pTitle'  => 'Tus cookies',
			'pAccept' => 'Aceptarlas todas',
			'pReject' => 'Rechazarlas todas',
			'pSave'   => 'Guardar mi elección',
			'close'   => 'Cerrar',
			'intro'   => 'Tú decides qué cookies aceptas. Puedes cambiar de opinión cuando quieras desde el enlace «Cookies» al pie de la web.',
			'necT'    => 'Imprescindibles',
			'necD'    => 'Hacen que la web funcione y recuerdan esta elección. Siempre activas.',
			'anaT'    => 'Estadísticas',
			'anaD'    => 'Nos dicen cuántas personas visitan la web, de dónde llegan y qué miran, para poder mejorarla (Google Analytics).',
			'mktT'    => 'Publicidad',
			'mktD'    => 'Sirven para medir y personalizar los anuncios (Google Ads, Meta).',
			'moreT'   => 'Más información',
			'moreD'   => 'Todos los detalles en la <a href="{cookies_url}">política de cookies</a> y en la <a href="{privacy_url}">política de privacidad</a>.',
			'reopen'  => 'Cookies: cambia tu elección',
			'link'    => 'Cookies',
		),
		'ca' => array(
			'title'   => 'Podem fer servir galetes?',
			'desc'    => 'Fem servir galetes d\'estadística i de publicitat per entendre com s\'utilitza el web i quins anuncis funcionen. Si dius que no, el web funciona igual.',
			'accept'  => 'Accepto',
			'reject'  => 'Rebutjo',
			'prefs'   => 'Tria tu',
			'footer'  => '<a href="{cookies_url}">Política de galetes</a> · <a href="{privacy_url}">Privacitat</a>',
			'pTitle'  => 'Les teves galetes',
			'pAccept' => 'Accepta-les totes',
			'pReject' => 'Rebutja-les totes',
			'pSave'   => 'Desa la meva tria',
			'close'   => 'Tanca',
			'intro'   => 'Tu decideixes quines galetes acceptes. Pots canviar d\'opinió quan vulguis des de l\'enllaç «Galetes» al peu de la web.',
			'necT'    => 'Imprescindibles',
			'necD'    => 'Fan que el web funcioni i recorden aquesta tria. Sempre actives.',
			'anaT'    => 'Estadístiques',
			'anaD'    => 'Ens diuen quantes persones visiten el web, d\'on arriben i què miren, per poder-lo millorar (Google Analytics).',
			'mktT'    => 'Publicitat',
			'mktD'    => 'Serveixen per mesurar i personalitzar els anuncis (Google Ads, Meta).',
			'moreT'   => 'Més informació',
			'moreD'   => 'Tots els detalls a la <a href="{cookies_url}">política de galetes</a> i a la <a href="{privacy_url}">política de privacitat</a>.',
			'reopen'  => 'Galetes: canvia la teva tria',
			'link'    => 'Galetes',
		),
		'fr' => array(
			'title'   => 'Pouvons-nous utiliser des cookies ?',
			'desc'    => 'Nous utilisons des cookies de statistiques et de publicité pour comprendre comment le site est utilisé et quelles annonces fonctionnent. Si vous refusez, le site fonctionne tout aussi bien.',
			'accept'  => 'J\'accepte',
			'reject'  => 'Je refuse',
			'prefs'   => 'Je choisis',
			'footer'  => '<a href="{cookies_url}">Politique de cookies</a> · <a href="{privacy_url}">Confidentialité</a>',
			'pTitle'  => 'Vos cookies',
			'pAccept' => 'Tout accepter',
			'pReject' => 'Tout refuser',
			'pSave'   => 'Enregistrer mon choix',
			'close'   => 'Fermer',
			'intro'   => 'C\'est vous qui décidez quels cookies vous acceptez. Vous pouvez changer d\'avis à tout moment via le lien « Cookies » en bas de page.',
			'necT'    => 'Indispensables',
			'necD'    => 'Ils font fonctionner le site et mémorisent ce choix. Toujours actifs.',
			'anaT'    => 'Statistiques',
			'anaD'    => 'Ils nous disent combien de personnes visitent le site, d\'où elles arrivent et ce qu\'elles regardent, pour pouvoir l\'améliorer (Google Analytics).',
			'mktT'    => 'Publicité',
			'mktD'    => 'Ils servent à mesurer et personnaliser les annonces (Google Ads, Meta).',
			'moreT'   => 'En savoir plus',
			'moreD'   => 'Tous les détails dans la <a href="{cookies_url}">politique de cookies</a> et la <a href="{privacy_url}">politique de confidentialité</a>.',
			'reopen'  => 'Cookies : modifier votre choix',
			'link'    => 'Cookies',
		),
		'pt' => array(
			'title'   => 'Podemos usar cookies?',
			'desc'    => 'Usamos cookies de estatística e de publicidade para perceber como o site é usado e que anúncios funcionam. Se recusar, o site funciona da mesma forma.',
			'accept'  => 'Aceito',
			'reject'  => 'Recuso',
			'prefs'   => 'Escolho eu',
			'footer'  => '<a href="{cookies_url}">Política de cookies</a> · <a href="{privacy_url}">Privacidade</a>',
			'pTitle'  => 'Os seus cookies',
			'pAccept' => 'Aceitar todos',
			'pReject' => 'Recusar todos',
			'pSave'   => 'Guardar a minha escolha',
			'close'   => 'Fechar',
			'intro'   => 'É você quem decide que cookies aceita. Pode mudar de ideia a qualquer momento através da ligação «Cookies» no rodapé.',
			'necT'    => 'Necessários',
			'necD'    => 'Fazem o site funcionar e guardam esta escolha. Sempre ativos.',
			'anaT'    => 'Estatísticas',
			'anaD'    => 'Dizem-nos quantas pessoas visitam o site, de onde vêm e o que veem, para o podermos melhorar (Google Analytics).',
			'mktT'    => 'Publicidade',
			'mktD'    => 'Servem para medir e personalizar os anúncios (Google Ads, Meta).',
			'moreT'   => 'Mais informações',
			'moreD'   => 'Todos os detalhes na <a href="{cookies_url}">política de cookies</a> e na <a href="{privacy_url}">política de privacidade</a>.',
			'reopen'  => 'Cookies: alterar a sua escolha',
			'link'    => 'Cookies',
		),
	);
}

/** URL legali per lingua; se mancano si usa la privacy policy di WordPress. */
function consensus_urls( $lang ) {
	$urls    = (array) consensus_get( 'urls' );
	$u       = isset( $urls[ $lang ] ) ? $urls[ $lang ] : array();
	$privacy = ! empty( $u['privacy'] ) ? $u['privacy'] : get_privacy_policy_url();
	$cookies = ! empty( $u['cookies'] ) ? $u['cookies'] : $privacy;
	return array(
		'cookies' => (string) $cookies,
		'privacy' => (string) $privacy,
	);
}

/** Testi finali per una lingua: predefiniti + personalizzazioni + URL. */
function consensus_texts( $lang ) {
	$defaults = consensus_default_texts();
	$base     = isset( $defaults[ $lang ] ) ? $defaults[ $lang ] : $defaults['en'];
	$custom   = (array) consensus_get( 'texts' );
	$t        = array_replace( $base, isset( $custom[ $lang ] ) ? (array) $custom[ $lang ] : array() );
	$urls     = consensus_urls( $lang );

	foreach ( $t as $k => $v ) {
		foreach ( array( 'cookies', 'privacy' ) as $u ) {
			if ( '' === $urls[ $u ] ) {
				// Nessuna pagina: resta il testo, senza link.
				$v = preg_replace( '#<a\s[^>]*href=["\']\{' . $u . '_url\}["\'][^>]*>(.*?)</a>#is', '$1', $v );
			}
			$v = str_replace( '{' . $u . '_url}', esc_url( $urls[ $u ] ), $v );
		}
		$t[ $k ] = $v;
	}
	if ( '' === $urls['cookies'] && '' === $urls['privacy'] && ( ! isset( $custom[ $lang ]['footer'] ) ) ) {
		$t['footer'] = '';
	}
	return $t;
}
