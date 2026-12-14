# Orest Bida cookieconsent: Bibliothek aktualisieren

Aktuell enthalten: **cookieconsent 3.3.1** (`vanilla-cookieconsent`, MIT).

| Datei in `src/Resources/public/` | Herkunft | Beim Update |
|---|---|---|
| `cookieconsent.umd.js`, `cookieconsent.css` | Orest Bida, unverändert aus `dist/` | ersetzen |
| `wsc-sylius-consent.js`, `wsc-sylius-consent.css` | eigen | nicht überschreiben |

```bash
cd src/Resources/public
V=3.3.1   # neue Version
for f in cookieconsent.umd.js cookieconsent.css; do
    curl -sfL "https://cdn.jsdelivr.net/npm/vanilla-cookieconsent@$V/dist/$f" -o "$f"
done
sha256sum cookieconsent.umd.js cookieconsent.css
```

Danach die Prüfsummen und die Version in `tests/Resources/LibraryAssetsTest.php` und oben in dieser Datei eintragen,
im DDEV den Banner prüfen („Alle akzeptieren“, „Nur notwendige“, Widerruf über den Fußzeilen-Link).

Die eigene Datei nutzt `CookieConsent.run()` (Optionen `mode`, `autoShow`, `hideFromBots`, `revision`, `cookie`, `guiOptions`,
`categories`, `language`, `onConsent`, `onChange`), `validConsent()`, `getUserPreferences()` und `acceptCategory()`. Bei einem Major-Update prüfen.
