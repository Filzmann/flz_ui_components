=== FLZ UI Components ===
Contributors: filzmann
Tags: ui, components, forms, accessibility, developer-tools
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 0.2.1-rc.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shared accessible UI components (form fields, buttons, notices) with versioned assets for WordPress plugins. FLZ infrastructure component.

== Description ==

FLZ UI Components provides reusable, semantic, keyboard-operable form components:

* Fields (text, email, select, checkbox, radio) with labels via `for`, required markers
* Notices with `role="status"` / `role="alert"`
* Assets registered versioned via `wp_enqueue_style()` / `wp_enqueue_script()`
* Visible focus (`:focus-visible`), screen-reader-only text (`.flz-ui-sr-only`)
* No external requests, no trackers

== Installation ==

1. Install and activate the plugin.
2. In your own plugins, declare `Requires Plugins: flz-ui-components` and use `flzlib_ui()`.

== Screenshots ==

1. UI components demo in the back office (screenshot-1.png)

== Changelog ==

= 0.2.1-rc.4 =
* * PCP hardening for the wordpress.org scan: nonce hints of the read-only GET helpers suppressed with documented `phpcs:ignore`.

= 0.2.1-rc.3 =
* Release candidate of the UI contract base for FLZ plugins
