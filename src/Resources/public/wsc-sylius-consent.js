/*
 * This file is part of WSC Sylius Orestbida Cookie Consent Bundle.
 *
 * (c) Christian Säum <Christian.Saeum@Web-SEO-Consulting.eu> - Web-SEO-Consulting.eu
 *
 * This source file is subject to the GNU Affero General Public License v3
 * that is bundled with this source code in the file LICENSE.
 */

/*
 * Cookie banner for the Sylius storefront (Orest Bida cookieconsent v3).
 *
 * The configuration comes from the data-config attribute of this script (no inline JavaScript).
 * The decision is mirrored into the cookie wsc_walkeros_consent ("a1m0": analytics yes, marketing no),
 * which the WSC walkerOS loader (walkeros-shop.js) reads once when the page loads. A change therefore
 * reloads the page, so the loader sees the new state. A cookie that already exists (for example from
 * the handover of the Sulu website) counts as the visitor's decision: no banner, no reload.
 */
(function (root) {
    'use strict';

    /**
     * @param {string} cookies document.cookie
     * @param {string} name cookie name
     * @returns {{analytics: boolean, marketing: boolean}|null}
     */
    function readConsent(cookies, name) {
        var match = new RegExp('(?:^|; )' + name + '=a([01])m([01])(?:;|$)').exec(cookies || '');
        return match ? { analytics: match[1] === '1', marketing: match[2] === '1' } : null;
    }

    /**
     * @param {string[]} accepted accepted categories of cookieconsent
     * @returns {string} "a1m0"
     */
    function consentValue(accepted) {
        var list = accepted || [];
        return 'a' + (list.indexOf('analytics') !== -1 ? 1 : 0) + 'm' + (list.indexOf('marketing') !== -1 ? 1 : 0);
    }

    /**
     * @param {{analytics: boolean, marketing: boolean}} consent
     * @returns {string[]}
     */
    function categoriesOf(consent) {
        var list = ['necessary'];
        if (consent.analytics) {
            list.push('analytics');
        }
        if (consent.marketing) {
            list.push('marketing');
        }
        return list;
    }

    /**
     * @param {string} name
     * @param {string} value
     * @param {number} days
     * @param {boolean} secure
     * @returns {string} cookie string for document.cookie
     */
    function cookieString(name, value, days, secure) {
        return name + '=' + value + '; path=/; max-age=' + (days * 24 * 60 * 60) + '; SameSite=Lax' + (secure ? '; Secure' : '');
    }

    function init(element) {
        var doc = root.document;
        var config;
        try {
            config = JSON.parse(element.getAttribute('data-config') || '');
        } catch (e) {
            return;
        }
        if (!config || !root.CookieConsent) {
            return;
        }

        var existing = readConsent(doc.cookie, config.consentCookie);
        var seeding = false;

        // Writes the cookie for the current decision; reloads when it changed, so the loader reads it.
        function sync() {
            var cc = root.CookieConsent;
            if (!cc.validConsent()) {
                return;
            }
            var value = consentValue(cc.getUserPreferences().acceptedCategories);
            var current = readConsent(doc.cookie, config.consentCookie);
            var same = current && ('a' + (current.analytics ? 1 : 0) + 'm' + (current.marketing ? 1 : 0)) === value;
            if (same) {
                return;
            }
            doc.cookie = cookieString(config.consentCookie, value, config.expiresDays, root.location.protocol === 'https:');
            if (!seeding) {
                root.location.reload();
            }
        }

        var sections = [{ title: config.texts.preferencesModal.title, description: config.texts.preferencesModal.intro }];
        var categories = {};
        config.categories.forEach(function (category) {
            sections.push({ title: category.title, description: category.description, linkedCategory: category.name });
            categories[category.name] = { enabled: !!category.enabled, readOnly: !!category.readOnly };
        });

        var consentModal = config.texts.consentModal;
        var preferencesModal = config.texts.preferencesModal;
        var translations = {};
        translations[config.language] = {
            consentModal: {
                title: consentModal.title,
                description: consentModal.description,
                acceptAllBtn: consentModal.acceptAll,
                acceptNecessaryBtn: consentModal.acceptNecessary,
                showPreferencesBtn: consentModal.showPreferences,
                footer: consentModal.footer,
            },
            preferencesModal: {
                title: preferencesModal.title,
                acceptAllBtn: preferencesModal.acceptAll,
                acceptNecessaryBtn: preferencesModal.acceptNecessary,
                savePreferencesBtn: preferencesModal.save,
                closeIconLabel: preferencesModal.close,
                sections: sections,
            },
        };

        var position = config.position;
        var promise = root.CookieConsent.run({
            mode: 'opt-in',
            autoShow: !existing,
            hideFromBots: true,
            revision: config.revision,
            cookie: { name: 'cc_cookie', expiresAfterDays: config.expiresDays, sameSite: 'Lax', secure: root.location.protocol === 'https:' },
            guiOptions: {
                consentModal: { layout: config.layout, position: position, equalWeightButtons: true, flipButtons: false },
                preferencesModal: { layout: 'box', position: 'right', equalWeightButtons: true, flipButtons: false },
            },
            categories: categories,
            language: { default: config.language, translations: translations },
            onConsent: sync,
            onChange: sync,
        });

        // The cookie exists already (handover from Sulu), the library has no decision yet: take it over silently.
        if (existing && promise && typeof promise.then === 'function') {
            promise.then(function () {
                if (!root.CookieConsent.validConsent()) {
                    seeding = true;
                    root.CookieConsent.acceptCategory(categoriesOf(existing));
                    seeding = false;
                }
            });
        }
    }

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = { readConsent: readConsent, consentValue: consentValue, categoriesOf: categoriesOf, cookieString: cookieString };
    } else if (root.document && root.document.currentScript) {
        init(root.document.currentScript);
    }
})(typeof window !== 'undefined' ? window : globalThis);
