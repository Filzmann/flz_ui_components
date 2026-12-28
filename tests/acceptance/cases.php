<?php
/**
 * Acceptance-Prüffälle für flz_ui_components (Shared Library: API-Verträge).
 *
 * Alleinige Quelle der Wahrheit für:
 *  - die automatisierte DDEV-Prüfung (scripts/check-acceptance, Workspace tagore-plugins)
 *  - die generierte Doku docs/acceptance-cases.md (scripts/acceptance/generate-docs.php)
 *
 * Die 'pruefung'-Closures laufen innerhalb von WordPress (lokale DDEV-Instanz)
 * und werfen bei Fehlschlag eine Exception.
 */

defined('ABSPATH') || exit;

return array(

	array(
		'id' => 'UIC-01',
		'bereich' => 'Renderer',
		'titel' => 'flzlib_ui() liefert Renderer mit Notice-Ausgabe',
		'schritte' => 'Notice über den Renderer erzeugen und prüfen.',
		'erwartung' => 'Die Notice enthält Meldung und Rolle=status; HTML ist gefiltert.',
		'pruefung' => static function (): void {
			$html = flzlib_ui()->notice('Synth-Hinweis', 'error');
			acc_assert(str_contains($html, 'Synth-Hinweis'), 'Meldung fehlt.');
			acc_assert(str_contains($html, 'role="status"'), 'Rolle=status fehlt.');
		},
	),
	array(
		'id' => 'UIC-02',
		'bereich' => 'Renderer',
		'titel' => 'Feld-Rendering escaped Attribute und Label',
		'schritte' => 'Textfeld mit Label und Wert rendern.',
		'erwartung' => 'Label und Wert erscheinen; Sonderzeichen im Wert sind escaped.',
		'pruefung' => static function (): void {
			$html = flzlib_ui()->field(array(
				'type' => 'text',
				'name' => 'acc_field',
				'label' => 'Synth-Label',
				'value' => 'Wert <b>fett</b>',
			));
			acc_assert(str_contains($html, 'Synth-Label'), 'Label fehlt.');
			acc_assert(!str_contains($html, '<b>fett</b>'), 'Wert wurde nicht escaped.');
			acc_assert(str_contains($html, '&lt;b&gt;'), 'Escaping fehlt.');
		},
	),
	array(
		'id' => 'UIC-03',
		'bereich' => 'Kses',
		'titel' => 'flzlib_ui_components_kses_html entfernt unerlaubte Tags und Attribute',
		'schritte' => 'HTML mit erlaubtem und unerlaubtem Markup filtern.',
		'erwartung' => 'Erlaubte Tags bleiben; script und onclick werden entfernt.',
		'pruefung' => static function (): void {
			$dirty = '<p onclick="x()">Text</p><script>alert(1)</script>';
			$clean = flzlib_ui_components_kses_html($dirty);
			acc_assert(str_contains($clean, '<p>Text</p>'), 'Erlaubtes Markup wurde entfernt.');
			acc_assert(!str_contains($clean, '<script'), 'script-Tag wurde nicht entfernt.');
			acc_assert(!str_contains($clean, 'onclick'), 'Event-Handler wurde nicht entfernt.');
		},
	),
	array(
		'id' => 'UIC-04',
		'bereich' => 'Validierung',
		'titel' => 'flzlib_ui_validate prüft Schema-Regeln',
		'schritte' => 'Gültige und ungültige Eingaben gegen ein Schema validieren.',
		'erwartung' => 'Gültige Eingabe: ok. Fehlende Pflicht und ungültige E-Mail: Fehler mit Feldbezug.',
		'pruefung' => static function (): void {
			$schema = array(
				'name' => array('required' => true),
				'email' => array('type' => 'email', 'required' => true),
			);
			$ok = flzlib_ui_validate(array('name' => 'Synth', 'email' => 'synth@example.test'), $schema);
			acc_assert($ok->is_valid() === true, 'Gültige Eingabe wurde abgelehnt.');

			$bad = flzlib_ui_validate(array('name' => '', 'email' => 'keine-mail'), $schema);
			acc_assert($bad->is_valid() === false, 'Ungültige Eingabe wurde akzeptiert.');
			$errors = $bad->errors();
			acc_assert(isset($errors['name']), 'Pflichtfeld-Fehler für name fehlt.');
			acc_assert(isset($errors['email']), 'Typ-Fehler für email fehlt.');
		},
	),
	array(
		'id' => 'UIC-05',
		'bereich' => 'Shortcode-Blöcke',
		'titel' => 'flzlib_ui_register_shortcode_block registriert Block und rendert Shortcode-Fallback',
		'schritte' => 'Test-Block registrieren; flzlib_ui_render_shortcode_block mit Attributen aufrufen.',
		'erwartung' => 'Block ist in der Registry; Rendering erzeugt Shortcode-Ausgabe mit Attributen.',
		'pruefung' => static function (): void {
			add_shortcode('flzui_acc_demo', static function ($atts) {
				$atts = shortcode_atts(array('x' => ''), (array) $atts, 'flzui_acc_demo');
				return 'demo:' . $atts['x'];
			});
			flzlib_ui_register_shortcode_block(array(
				'name' => 'flzui/acc-demo',
				'shortcode' => 'flzui_acc_demo',
				'title' => 'Acceptance Demo',
				'attributes' => array('x' => array('type' => 'string', 'default' => '')),
			));
			$registry = WP_Block_Type_Registry::get_instance();
			acc_assert($registry->is_registered('flzui/acc-demo'), 'Block wurde nicht registriert.');
			$html = flzlib_ui_render_shortcode_block(array('shortcode' => 'flzui_acc_demo', 'attributes' => array('x' => array('type' => 'string'))), array('x' => '42'));
			acc_assert(str_contains($html, 'demo:42'), 'Shortcode-Rendering lieferte falsche Ausgabe.');
		},
	),
	array(
		'id' => 'UIC-06',
		'bereich' => 'Admin-Guard',
		'titel' => 'flzlib_ui_assert_admin_request verweigert Nicht-Berechtigte und akzeptiert POST-Nonce-Prüfung',
		'schritte' => 'Guard als Subscriber (wp_die) und als Admin ohne POST (ok) prüfen.',
		'erwartung' => 'Subscriber wird per wp_die abgewiesen; Admin-GET ohne POST passiert.',
		'pruefung' => static function (): void {
			acc_set_user(acc_subscriber_user_id());
			$caught = null;
			try {
				flzlib_ui_assert_admin_request('manage_options', 'flz-ui-components', 'acc_guard');
			} catch (AccWpDie $e) {
				$caught = $e;
			}
			acc_assert($caught instanceof AccWpDie, 'Subscriber wurde nicht abgewiesen.');

			acc_set_user(acc_admin_user_id());
			$_SERVER['REQUEST_METHOD'] = 'GET';
			flzlib_ui_assert_admin_request('manage_options', 'flz-ui-components', 'acc_guard');
		},
	),
	array(
		'id' => 'UIC-07',
		'bereich' => 'Formatierung',
		'titel' => 'Datumsformatierung liefert deutsches Format bzw. Fallback',
		'schritte' => 'flzlib_ui_format_date mit gültigem und ungültigem Wert aufrufen.',
		'erwartung' => 'Gültiges Datum wird als TT.MM.JJ ausgegeben; ungültiger Wert liefert Fallback.',
		'pruefung' => static function (): void {
			acc_assert(flzlib_ui_format_date('2026-12-07') === '07.12.26', 'Deutsches Datum falsch: ' . flzlib_ui_format_date('2026-12-07'));
			acc_assert(flzlib_ui_format_date('unsinn', 'fallback') === 'fallback', 'Fallback fehlt.');
		},
	),
);
