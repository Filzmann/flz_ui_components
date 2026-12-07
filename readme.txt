=== FLZ UI Components ===
Contributors: filzmann
Tags: ui, components, forms, accessibility, developer-tools, infrastructure
Requires at least: 6.5
Tested up to: 6.8
Requires PHP: 8.1
Stable tag: 0.2.1-rc.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Gemeinsame, barrierearme UI-Komponenten (Formularfelder, Buttons, Hinweise) mit
enqueuebaren Assets für FLZ-Fachplugins. Infrastruktur-Komponente — nicht für den
Endanwender allein gedacht.

== Description ==

FLZ UI Components stellt wiederverwendbare, semantische und per Tastatur bedienbare
Formular-Komponenten bereit:

* Felder (Text, E-Mail, Select, Checkbox, Radio), Labels mit `for`, Pflicht-Markierung
* Hinweise/Notices mit `role="status"`/`role="alert"`
* Assets werden versioniert über `wp_enqueue_style()`/`wp_enqueue_script()` registriert
* Sichtbarer Fokus (`:focus-visible`), Screenreader-Only-Texte (`.flz-ui-sr-only`)
* Keine externen Requests, keine Tracker

== Installation ==

1. Plugin installieren und aktivieren.
2. In eigenen Plugins per `Requires Plugins: flz_ui_components` abhängen und `flz_ui()` nutzen.

== Changelog ==

= 0.2.1-rc.3 =
* Release-Kandidat der UI-Vertragsbasis für FLZ-Fachplugins
