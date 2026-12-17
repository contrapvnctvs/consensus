/* Consensus · configurazione di CookieConsent v3 */
(function () {
	'use strict';
	var cfg = window.consensusConfig;
	if (!cfg || !window.CookieConsent) { return; }
	var t = cfg.texts;
	var P = cfg.dlPrefix || 'consensus';

	function gtag() { window.dataLayer = window.dataLayer || []; window.dataLayer.push(arguments); }

	function updateGoogle() {
		var a = CookieConsent.acceptedCategory('analytics');
		var m = CookieConsent.acceptedCategory('marketing');
		gtag('consent', 'update', {
			analytics_storage: a ? 'granted' : 'denied',
			functionality_storage: a ? 'granted' : 'denied',
			personalization_storage: m ? 'granted' : 'denied',
			ad_storage: m ? 'granted' : 'denied',
			ad_user_data: m ? 'granted' : 'denied',
			ad_personalization: m ? 'granted' : 'denied'
		});
		var ev = { event: P + '_update' };
		ev[P + '_analytics'] = a;
		ev[P + '_marketing'] = m;
		window.dataLayer.push(ev);
	}

	// Solo la categoria (smartphone / tablet / computer). Gli iPad recenti si presentano come Mac: si riconoscono dal touch.
	function deviceType() {
		var ua = navigator.userAgent || '';
		if (/iPad|Tablet|PlayBook|Silk|Kindle/i.test(ua) || (/Android/i.test(ua) && !/Mobile/i.test(ua)) || (/Macintosh/.test(ua) && navigator.maxTouchPoints > 1)) { return 'tablet'; }
		if (/Mobi|iPhone|iPod|Android|BlackBerry|Opera Mini|IEMobile/i.test(ua)) { return 'mobile'; }
		return 'desktop';
	}

	function logConsent() {
		try {
			var p = CookieConsent.getUserPreferences();
			fetch(cfg.logUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					consentId: CookieConsent.getCookie('consentId'),
					action: p.acceptType === 'all' ? 'accept_all' : (p.acceptType === 'necessary' ? 'reject_all' : 'custom'),
					categories: p.acceptedCategories,
					revision: cfg.revision,
					lang: cfg.lang,
					device: deviceType(),
					page: location.pathname
				}),
				keepalive: true,
				credentials: 'omit'
			});
		} catch (e) { /* il registro non deve mai bloccare il sito */ }
	}

	function revokeWooAttribution() {
		if (!CookieConsent.acceptedCategory('analytics') && window.wc_order_attribution) {
			window.wc_order_attribution.setOrderTracking(false);
		}
	}

	// "/^_ga/" -> RegExp, "_fbp" -> stringa
	function cookieList(list) {
		return (list || []).map(function (n) {
			var m = /^\/(.+)\/([gimsuy]*)$/.exec(n);
			if (m) { try { return { name: new RegExp(m[1], m[2]) }; } catch (e) { return null; } }
			return { name: n };
		}).filter(Boolean);
	}

	var tr = {};
	tr[cfg.lang] = {
		consentModal: {
			title: t.title,
			description: t.desc,
			acceptAllBtn: t.accept,
			acceptNecessaryBtn: t.reject,
			showPreferencesBtn: t.prefs,
			footer: t.footer
		},
		preferencesModal: {
			title: t.pTitle,
			acceptAllBtn: t.pAccept,
			acceptNecessaryBtn: t.pReject,
			savePreferencesBtn: t.pSave,
			closeIconLabel: t.close,
			sections: [
				{ description: t.intro },
				{ title: t.necT, description: t.necD, linkedCategory: 'necessary' },
				{ title: t.anaT, description: t.anaD, linkedCategory: 'analytics' },
				{ title: t.mktT, description: t.mktD, linkedCategory: 'marketing' },
				{ title: t.moreT, description: t.moreD }
			]
		}
	};

	CookieConsent.run({
		revision: cfg.revision,
		disablePageInteraction: !!cfg.blockInteraction,
		cookie: { name: cfg.cookieName, expiresAfterDays: cfg.cookieDays },
		guiOptions: {
			consentModal: { layout: cfg.layout, position: cfg.position, equalWeightButtons: true, flipButtons: false },
			preferencesModal: { layout: 'box', equalWeightButtons: true, flipButtons: false }
		},
		categories: {
			necessary: { enabled: true, readOnly: true },
			analytics: { autoClear: { cookies: cookieList(cfg.autoClear && cfg.autoClear.analytics) } },
			marketing: { autoClear: { cookies: cookieList(cfg.autoClear && cfg.autoClear.marketing) } }
		},
		onFirstConsent: function () { logConsent(); },
		onConsent: function () { updateGoogle(); },
		onChange: function (ev) {
			updateGoogle(); revokeWooAttribution(); logConsent();
			// Se si ritira un consenso, gli script già caricati restano in memoria: si ricarica la pagina.
			var revoked = (ev && ev.changedCategories || []).some(function (c) { return !CookieConsent.acceptedCategory(c); });
			if (revoked) { setTimeout(function () { location.reload(); }, 300); }
		},
		language: { default: cfg.lang, translations: tr }
	});

	// Link per riaprire le preferenze anche dai menu di WordPress, dove non si
	// possono aggiungere attributi: URL "#consensus-cookies" o classe CSS
	// "consensus-cookies" (sul link o sulla voce di menu). Anche i link lasciati da
	// CookieYes (classe "cky-banner-element") sui siti migrati.
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a[href$="#consensus-cookies"], a.consensus-cookies, .consensus-cookies > a, .cky-banner-element');
		if (!a) { return; }
		e.preventDefault();
		CookieConsent.showPreferences();
	});
})();
