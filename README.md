# WSC Sylius Orestbida Cookie Consent Bundle

Cookie-Banner für den Sylius-Shop auf Basis von [Orest Bida cookieconsent](https://github.com/orestbida/cookieconsent) 3.3.1.
Er schreibt die Entscheidung in das Cookie `wsc_walkeros_consent` (`a1m0` = Statistik ja, Marketing nein). Dieses Cookie liest das
Bundle `wsc/sylius-walkeros-bundle`, bevor es `walker.js` lädt. Damit trackt Sylius auch **ohne** die Sulu-Website davor.

## Installation

```bash
composer require wsc/sylius-orestbida-cookie-consent-bundle
bin/console assets:install public
```

Das Bundle trägt sich über Symfony Flex in `config/bundles.php` ein (sonst von Hand:
`WSC\SyliusOrestbidaCookieConsentBundle\WSCSyliusOrestbidaCookieConsentBundle::class => ['all' => true]`).
Banner und Fußzeilen-Link kommen per Twig Hooks in das Layout, es ist keine Vorlage zu überschreiben.

## Konfiguration

`config/packages/wsc_sylius_orestbida_cookie_consent.yaml`:

```yaml
wsc_sylius_orestbida_cookie_consent:
    enabled: true            # false, wenn die Einwilligung von der Sulu-Website kommt (Übergang)
    revision: 1              # erhöhen, wenn sich Texte oder Kategorien ändern: Besucher werden neu gefragt
    cookie_expires_days: 365
    privacy_url: /datenschutz
    imprint_url: /impressum
    layout: box              # box | cloud | bar
    position: 'bottom center'
    marketing: true          # false: nur Notwendig und Statistik
```

Texte stehen in `src/translations/WSCSyliusOrestbidaCookieConsent.{de,en}.yaml` und lassen sich im Projekt überschreiben
(`translations/WSCSyliusOrestbidaCookieConsent.de.yaml`).

## Verhalten

- Erstbesuch: Banner. „Alle akzeptieren“, „Nur notwendige“ oder „Einstellungen“.
- Die Entscheidung wird als `cc_cookie` (Bibliothek) und als `wsc_walkeros_consent` gespeichert. Ändert sich der Wert, lädt die Seite
  einmal neu, weil der walkerOS-Lader das Cookie nur beim Laden liest.
- Existiert `wsc_walkeros_consent` schon (zum Beispiel vom Übergang aus Sulu), gilt es als Entscheidung: kein Banner, kein Neuladen.
- Widerruf: Der Link „Cookie-Einstellungen“ in der Fußzeile öffnet die Einstellungen. Das Bundle `wsc/sylius-walkeros-bundle` bringt
  einen eigenen Link zur Sulu-Seite mit. Läuft dieses Bundle, ist `wsc_sylius_orestbida_cookie_consent` mit `enabled: true` die
  Einwilligungsquelle und der Sulu-Link kann entfallen.
- Kein Inline-JavaScript (CSP ohne `unsafe-inline`): die Konfiguration steht als JSON im `data-config` des Skripts.

## Bibliothek aktualisieren

Siehe `README-Orestbida-Update.md`.

## Tests

```bash
composer update
vendor/bin/phpunit
vendor/bin/phpstan analyse --configuration=phpstan.neon
vendor/bin/php-cs-fixer fix --dry-run --diff --config=.php-cs-fixer.dist.php
```

Lizenz: AGPL-3.0-or-later, siehe `LICENSE`.
