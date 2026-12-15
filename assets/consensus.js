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

	// Pulsante fisso per riaprire le preferenze (facoltativo).
	function addReopen() {
		if (document.getElementById('consensus-reopen')) { return; }
		var b = document.createElement('button');
		b.id = 'consensus-reopen';
		b.type = 'button';
		b.setAttribute('aria-label', t.reopen);
		b.title = t.reopen;
		b.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a9 9 0 1 0 9 9 3 3 0 0 1-3-3 3 3 0 0 1-3-3 3 3 0 0 1-3-3z"/><circle cx="8.5" cy="10.5" r=".6" fill="currentColor"/><circle cx="12" cy="15.5" r=".6" fill="currentColor"/><circle cx="16" cy="13" r=".6" fill="currentColor"/></svg>';
		b.addEventListener('click', function () { CookieConsent.showPreferences(); });
		document.body.appendChild(b);
	}
	if (cfg.showReopen) {
		if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', addReopen); } else { addReopen(); }
	}
})();
