# Changelog

Alle wesentlichen Änderungen an `flz_ui_components` werden in dieser Datei
dokumentiert. Ein Datum wird erst bei einer tatsächlichen Veröffentlichung
ergänzt.

## Unreleased

- Dual-Use/Vendoring: Konstanten `defined()`-guarded, Class-/Function-Requires
  guarded, Funktionsdeklarationen in einem `function_exists`-Block;
  `FLZLIB_UI_COMPONENTS_URL` wird aus `plugin_dir_url(__FILE__)` abgeleitet (statt
  `plugins_url()` mit hartkodiertem Verzeichnis); Demo-Admin-Seite registriert nur
  ohne `FLZLIB_UI_COMPONENTS_EMBEDDED`. Dadurch als vendored Kopie in Fachplugins
  ladbar, ohne mit einer Standalone-Kopie zu kollidieren. Tests:
  `tests/embedded-contract-smoke.php`, `tests/standalone-hooks-smoke.php`,
  `tests/double-include-smoke.php`. Sync in Fachplugins via Workspace-Skript
  `scripts/sync-vendored-libs`.
## 0.2.2

- admin-guard: Textdomain als String-Literal (`'flz-ui-components'`) in allen i18n-Aufrufen; `$textdomain`-Parameter der drei Guard-/Fehlerfunktionen entfernt (Signaturänderung, alle Workspace-Aufrufer aktualisiert). Behebt die `NonSingularStringLiteralDomain`-ERRORs des wordpress.org-Upload-Scans.

## 0.2.1-rc.4 (2026-12-09)

- - PCP-Härtung für den wordpress.org-Scan: Nonce-Hinweise der read-only GET-Helfer (`flzlib_ui_admin_orderby`, `flzlib_ui_admin_order`, `flzlib_ui_admin_filter_text`) per dokumentiertem `phpcs:ignore` unterdrückt; Schreibzugriffe bleiben nonce-geschützt.

## 0.2.1-rc.3

- `editable_row` unterstützt nun einen breiten WordPress-Editor in der
  Detailzeile; dessen Inhalt wird sicher an den vorhandenen Save-Button der
  Zeile gebunden.

## 0.2.1-rc.2

- Editierbare Tabellenzeilen mit der logischen Klasse `alternate` erhalten
  unabhängig von aufklappbaren Detailzeilen eine explizite Streifenfarbe.

## 0.2.1-rc.1

- Sichtbare Pluginbeschreibung, Demo-Einleitung und Blockkategorie für den
  schulunabhängigen Demo-Kandidaten neutralisiert; technische IDs bleiben stabil.

- Reproduzierbare PR-/Main-CI für PHP 8.1 und 8.5 ergänzt.
- Branchgleiche Verbraucherprüfungen für die drei Fachplugins ergänzt.
- Formale Lizenz- und Abnahmenachweise in den Delivery-Vertrag aufgenommen.
- PHP-/JavaScript-No-Regression-Ratschen bei 54,34 beziehungsweise
  54,05 Prozent remote enforced.
- Reproduzierbaren Ein-Wurzel-ZIP-Bau mit Manifest, SHA-256 und CI-Prüfung
  ergänzt.

## 0.2.0

- Assets werden erst bei tatsächlicher Verwendung geladen.
- Inline-Ereignisse durch delegierte JavaScript-Verträge ersetzt und freie
  Ereignisattribute aus dem Renderer-Vertrag ausgeschlossen.
- Dynamische Shortcode-Blöcke und gemeinsame Formular-/Rendering-Helfer
  stabilisiert und mit Smoke-Tests abgesichert.

- wordpress.org Plugin Check: Textdomain in Übersetzungen auf slug-konforme
  `flz-ui-components` (statt `flz_ui_components`) korrigiert; vendored Kopien
  werden vom Sync korrekt auf die jeweilige Consumer-Textdomain umgeschrieben.
