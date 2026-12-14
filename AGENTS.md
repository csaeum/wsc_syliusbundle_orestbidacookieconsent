@/home/csaeum/AI-Rules-MD/base.md
@/home/csaeum/AI-Rules-MD/git.md
@CICD-Actions.md
@Projekt.md

## Sylius

- Es gibt keine globale `sylius.md`. Maßgeblich ist `Projekt.md`; allgemeine Regeln kommen aus `base.md` und `git.md`.
- Sylius 2 (`sylius/sylius ^2.0`), PHP 8.4, Symfony 7, Twig Hooks für Template-Erweiterungen (keine Kopien ganzer Templates).

## DDEV

- DDEV-Verzeichnis: `~/Entwicklungsumgebung/ddev/sylius-shop/` (Projekt `sylius-shop`, https://sylius-shop.ddev.site)
- Bundle im DDEV: `/var/www/html/packages/wsc_syliusbundle_orestbidacookieconsent` (per `rsync` gespiegelt, ohne `vendor/` und `composer.lock`)
- Quellcode wird **nur** unter `~/Entwicklungsumgebung/Forgejo/Sylius-Bundles/wsc_syliusbundle_orestbidacookieconsent` bearbeitet, nie im DDEV.
- Das Headless-Bundle `wsc_sulubundle_syliusheadless` wird parallel in einer anderen Sitzung bearbeitet: **nicht** in dieses oder ein anderes DDEV-Projekt spiegeln oder installieren, nur lesen.
