---
name: sylius-orestbida-cookie-consent-status
description: "Erste Version fertig und im DDEV geprüft, Release v2026-12-1"
updated: 2026-12-06
---

## Aktueller Stand — 2026-12-06

**Aktives Issue:** #1 — Cookie-Banner für Sylius.
**Stand:** Bundle gebaut und im DDEV (`sylius-shop`) geprüft: Banner erscheint, „Alle akzeptieren“ setzt `wsc_walkeros_consent=a1m1`, nach dem
Neuladen lädt `walker.js` und `page view` erreicht den Collector. „Nur notwendige“/Widerruf lädt `walker.js` nicht. Ein vorhandenes Cookie
(Übergang aus Sulu) wird ohne Banner übernommen. PHPUnit 14 Tests, PHPStan Level 8 und PHP-CS-Fixer ohne Befund.
**Nächster Schritt:** Texte und Datenschutz-Links mit dem echten Shop abstimmen; Entscheidung, ob Komfort/Social Media und Consent Mode v2 gebraucht werden (siehe `Projekt.md`).

## Streng beachten (prüft kein Test)

- Läuft das Bundle neben dem Sulu-Übergang, nicht beide Einwilligungsquellen widersprüchlich konfigurieren.
