/**
 * Consent banner — progressive enhancement.
 *
 * Core content works without this file; it only remembers the visitor's
 * privacy preference in the browser. When the WP Consent API plugin is
 * active, the consent choice is also recorded there so consent-aware
 * plugins (WP Statistics, for example) can honor it.
 */
(function () {
	'use strict';

	var consentKey = 'fetchfolio-next-consent';

	// Consent categories the banner speaks for in the WP Consent API.
	var consentCategories = ['statistics', 'statistics-anonymous', 'marketing'];
	var consentValues = { accept: 'allow', reject: 'deny', necessary: 'deny' };

	// Consent recorded by the WP Consent API, if any.
	function apiConsent() {
		var match = document.cookie.match(/(?:^|;\s*)wp_consent_statistics=(allow|deny)/);
		if (!match) return null;
		return match[1] === 'allow' ? 'accept' : 'reject';
	}

	function readConsent() {
		try {
			var saved = localStorage.getItem(consentKey);
			if (saved === 'accept' || saved === 'reject' || saved === 'necessary') return saved;
		} catch (e) {}
		return apiConsent();
	}

	function applyApiConsent(choice) {
		if (typeof window.wp_set_consent !== 'function') return;
		var value = consentValues[choice];
		if (!value) return;
		consentCategories.forEach(function (category) {
			window.wp_set_consent(category, value);
		});
	}

	function storeConsent(choice) {
		try { localStorage.setItem(consentKey, choice); } catch (e) {}
		applyApiConsent(choice);
	}

	document.addEventListener('DOMContentLoaded', function () {
		var banner = document.querySelector('[data-ffn-consent-banner]');
		var saved = readConsent();
		if (saved) applyApiConsent(saved);

		if (banner && !saved) {
			banner.hidden = false;
			banner.addEventListener('click', function (event) {
				var button = event.target.closest('[data-ffn-consent]');
				if (!button) return;
				storeConsent(button.getAttribute('data-ffn-consent'));
				banner.hidden = true;
			});
		}
	});
})();
