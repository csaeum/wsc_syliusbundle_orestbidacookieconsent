# Projekt: WSC Sylius Orestbida Cookie Consent Bundle

**Ziel:** Sylius solo (ohne Sulu) trackt alle GA4-/E-Commerce-Events nach Einwilligung. Dafür braucht der Shop einen Banner, der
das Cookie `wsc_walkeros_consent` setzt, das `wsc/sylius-walkeros-bundle` liest.

## Entscheidungen

- **Vorlage ist `wsc_swplugin_cookieorestbida`, aber kleiner.** Keine Datenbank und keine Admin-Oberfläche: Kategorien (Notwendig,
  Statistik, Marketing) und Texte kommen aus Konfiguration und Übersetzungsdateien. Grund: Das walkerOS-Cookie kennt nur zwei
  Schalter (`a`, `m`). Eine Verwaltung kommt erst, wenn weitere Dienste im Shop blockiert werden müssen.
- **Neuladen nach der Entscheidung.** `walkeros-shop.js` liest das Cookie einmal beim Laden. Ein Neuladen ist einfacher und
  sicherer als den Lader nachträglich anzustoßen.
- **Ein vorhandenes `wsc_walkeros_consent` zählt als Entscheidung** (Übergang aus Sulu), damit Besucher dort nicht ein zweites Mal gefragt werden.
- **Kein Inline-JavaScript:** Konfiguration als JSON in `data-config`.
- **Die Bibliothek bleibt unverändert** (Prüfsumme im Test).

## Offen

- Kategorien Komfort und Social Media (im Shopware-Plugin vorhanden) fehlen, das walkerOS-Cookie braucht sie nicht.
- Google Consent Mode v2 (wie im Shopware-Plugin) ist nicht eingebaut.
- Weitere Dienste blockieren (`manageScriptTags`) gibt es nicht.
