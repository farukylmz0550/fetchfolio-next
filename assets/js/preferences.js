/**
 * Theme toggle and consent banner — progressive enhancement.
 *
 * Core content works without this file; it only remembers the visitor's
 * appearance choice and privacy preference in the browser. When the WP
 * Consent API plugin is active, the consent choice is also recorded there
 * so consent-aware plugins (WP Statistics, for example) can honor it.
 */
(function () {
	'use strict';

	var themeKey = 'fetchfolio-next-theme';
	var consentKey = 'fetchfolio-next-consent';
	var root = document.documentElement;

	// Consent categories the banner speaks for in the WP Consent API.
	var consentCategories = ['statistics', 'statistics-anonymous', 'marketing'];
	var consentValues = { accept: 'allow', reject: 'deny', necessary: 'deny' };

	function applyTheme(theme, save) {
		root.dataset.theme = theme;

		var button = document.querySelector('[data-ffn-theme-toggle]');
		if (!button) return;

		var light = theme === 'light';
		button.setAttribute('aria-pressed', String(light));
		button.setAttribute(
			'aria-label',
			light ? button.dataset.ffnDarkAria : button.dataset.ffnLightAria
		);

		var label = button.querySelector('.theme-toggle-label');
		if (label) label.textContent = light ? button.dataset.ffnDarkText : button.dataset.ffnLightText;

		var icon = button.querySelector('[aria-hidden="true"]');
		if (icon) icon.textContent = light ? '☾' : '☼';

		if (save) {
			try { localStorage.setItem(themeKey, theme); } catch (e) {}
		}
	}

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
		var toggle = document.querySelector('[data-ffn-theme-toggle]');
		if (toggle) {
			applyTheme(root.dataset.theme === 'light' ? 'light' : 'dark', false);
			toggle.addEventListener('click', function () {
				applyTheme(root.dataset.theme === 'light' ? 'dark' : 'light', true);
			});
		}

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
