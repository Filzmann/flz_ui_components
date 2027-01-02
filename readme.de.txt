=== FLZ UI Components ===
Contributors: filzmann
Tags: ui, components, forms, accessibility, developer-tools
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.2.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Wiederverwendbare barrierearme UI-Komponenten (Formularfelder, Buttons, Hinweise) mit versionierten Assets für WordPress-Plugins. FLZ-Infrastruktur-Komponente.

== Beschreibung ==

FLZ UI Components stellt wiederverwendbare, semantische, per Tastatur bedienbare Formular-Komponenten bereit:

* Felder (Text, E-Mail, Select, Checkbox, Radio) mit Labels über `for`, Pflichtmarkern
* Hinweise mit `role="status"` / `role="alert"`
* Assets versioniert registriert über `wp_enqueue_style()` / `wp_enqueue_script()`
* Sichtbarer Fokus (`:focus-visible`), Screenreader-only-Text (`.flz-ui-sr-only`)
* Keine externen Requests, keine Tracker

== Installation ==

1. Plugin installieren und aktivieren.
2. In eigenen Plugins `Requires Plugins: flz-ui-components` deklarieren und `flzlib_ui()` verwenden.

== Screenshots ==

1. 1. UI-Komponenten-Demo im Backoffice (screenshot-1.png)

== Changelog ==

= 0.2.2 =
* admin-guard: Textdomain ist jetzt in allen i18n-Aufrufen ein einzelnes String-Literal (`'flz-ui-components'`); der Parameter `$textdomain` entfällt aus `flzlib_ui_assert_admin_request()`, `flzlib_ui_assert_csv_export_request()` und `flzlib_ui_render_admin_error()` — behebt `WordPress.WP.I18n.NonSingularStringLiteralDomain`-Fehler des wordpress.org-Upload-Scans.

= 0.2.1-rc.4 =
* PCP-Härtung für den wordpress.org-Scan: Nonce-Hinweise der schreibgeschützten GET-Helfer mit dokumentiertem `phpcs:ignore` unterdrückt.

= 0.2.1-rc.3 =
* Release-Kandidat der UI-Vertragsbasis für FLZ-Plugins
