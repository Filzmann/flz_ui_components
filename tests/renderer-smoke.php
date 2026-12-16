<?php
/**
 * Minimaler Smoke-Test für Renderer und Icon-Alternativtexte.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/../../');
}

if (!function_exists('esc_attr')) {
    function esc_attr($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_html')) {
    function esc_html($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_html__')) {
    function esc_html__($value, $domain = 'default')
    {
        return esc_html($value);
    }
}

if (!function_exists('esc_textarea')) {
    function esc_textarea($value)
    {
        return htmlspecialchars((string) $value, ENT_NOQUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_url')) {
    function esc_url($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('wp_kses_post')) {
    function wp_kses_post($value)
    {
        return (string) $value;
    }
}

if (!function_exists('wp_editor')) {
    function wp_editor($content, $editor_id, $settings = array())
    {
        $name = isset($settings['textarea_name']) ? (string) $settings['textarea_name'] : (string) $editor_id;
        echo '<textarea name="' . esc_attr($name) . '" id="' . esc_attr($editor_id) . '">' . esc_textarea($content) . '</textarea>';
    }
}

if (!function_exists('selected')) {
    function selected($selected, $current, $echo = true)
    {
        $result = (string) $selected === (string) $current ? ' selected="selected"' : '';

        if ($echo) {
            echo esc_attr($result);
        }

        return $result;
    }
}

if (!function_exists('disabled')) {
    function disabled($disabled, $current = true, $echo = true)
    {
        $result = (bool) $disabled === (bool) $current ? ' disabled="disabled"' : '';

        if ($echo) {
            echo esc_attr($result);
        }

        return $result;
    }
}

require_once __DIR__ . '/../includes/class-flz-ui-components-validation-result.php';
require_once __DIR__ . '/../includes/class-flz-ui-components-renderer.php';

function flzlib_ui_components_renderer_assert($condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$renderer = new Flzlib_Ui_Components_Renderer();
$thrown = false;

try {
    $renderer->icon_button(
        array(
            'icon'  => 'plus',
            'label' => 'Neu',
        )
    );
} catch (InvalidArgumentException $exception) {
    $thrown = true;
}

flzlib_ui_components_renderer_assert($thrown, 'Icon-Button ohne icon_alt wurde nicht abgelehnt.');

$button = $renderer->button_new();
flzlib_ui_components_renderer_assert(false !== strpos($button, 'aria-label="Neu anlegen"'), 'Plus-Button enthält keinen funktionalen Icon-Alternativtext.');
flzlib_ui_components_renderer_assert(false !== strpos($button, 'title="Neu anlegen"'), 'Icon-only Button enthält keinen Hover-Titel.');

$delete_button = $renderer->button_delete(array('label' => 'Eintrag löschen'));
flzlib_ui_components_renderer_assert(false !== strpos($delete_button, 'flz-ui-button--danger'), 'Löschen-Button nutzt nicht die Danger-Variante.');
flzlib_ui_components_renderer_assert(false !== strpos($delete_button, 'aria-label="Eintrag löschen"'), 'Löschen-Button nutzt keinen funktionalen Alt-Text.');
flzlib_ui_components_renderer_assert(false !== strpos($delete_button, 'type="submit"'), 'Löschen-Button sendet Formulare nicht standardmäßig ab.');
flzlib_ui_components_renderer_assert(false !== strpos($delete_button, 'data-flz-ui-confirm='), 'Löschen-Button hat keine deklarative Sicherheitsabfrage.');
flzlib_ui_components_renderer_assert(false === strpos($delete_button, 'onclick='), 'Löschen-Button enthält weiterhin einen CSP-unsicheren Inline-Handler.');

$upload_button = $renderer->button_upload(array('label' => 'CSV importieren'));
flzlib_ui_components_renderer_assert(false !== strpos($upload_button, 'flz-ui-button--warning'), 'Upload-/Import-Button nutzt nicht die Warning-Variante.');
flzlib_ui_components_renderer_assert(false !== strpos($upload_button, 'überschrieben'), 'Upload-/Import-Button warnt nicht vor Überschreiben.');

$filter_button = $renderer->button_filter(array('label' => 'Liste filtern'));
flzlib_ui_components_renderer_assert(false !== strpos($filter_button, 'aria-label="Liste filtern"'), 'Filtern-Button nutzt keinen funktionalen Alt-Text.');

$form = $renderer->form_start(array('method' => 'get', 'hidden' => array('page' => 'flz-ui-components')));
flzlib_ui_components_renderer_assert(false !== strpos($form, '<form'), 'Formularstart wurde nicht gerendert.');
flzlib_ui_components_renderer_assert(false !== strpos($form, 'method="get"'), 'Formularmethode wurde nicht übernommen.');
flzlib_ui_components_renderer_assert(false !== strpos($form, 'name="page"'), 'Hidden Field im Formularstart fehlt.');
flzlib_ui_components_renderer_assert(false !== strpos($form, 'value="flz-ui-components"'), 'Hidden-Field-Wert wurde nicht gerendert.');

$hidden = $renderer->hidden('selected', 17, array('id' => 'selected'));
flzlib_ui_components_renderer_assert(false !== strpos($hidden, 'type="hidden"'), 'Hidden Helper rendert kein Hidden Input.');
flzlib_ui_components_renderer_assert(false !== strpos($hidden, 'name="selected"'), 'Hidden Helper übernimmt den Feldnamen nicht.');

$icon_button = $renderer->icon_button(
    array(
        'icon'     => 'edit',
        'icon_alt' => 'Eintrag bearbeiten',
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($icon_button, 'flz-ui-sr-only'), 'Icon-Button blendet den Text nicht visuell aus.');
flzlib_ui_components_renderer_assert(false !== strpos($icon_button, 'aria-label="Eintrag bearbeiten"'), 'Icon-Button nutzt den funktionalen Alt-Text nicht als Accessible Name.');

$radio = $renderer->radio_input(array('name' => 'slot_id', 'value' => 3, 'checked' => true, 'required' => true));
flzlib_ui_components_renderer_assert(false !== strpos($radio, 'type="radio"'), 'Radio-Input Helper rendert kein Radio Input.');
flzlib_ui_components_renderer_assert(false !== strpos($radio, 'checked'), 'Radio-Input Helper übernimmt checked nicht.');

$checkbox = $renderer->checkbox_input(array('name' => 'active', 'checked' => true));
flzlib_ui_components_renderer_assert(false !== strpos($checkbox, 'type="checkbox"'), 'Checkbox-Input Helper rendert kein Checkbox Input.');
flzlib_ui_components_renderer_assert(false !== strpos($checkbox, 'checked'), 'Checkbox-Input Helper übernimmt checked nicht.');

$field = $renderer->input(
    'email',
    array(
        'name'     => 'email',
        'label'    => 'E-Mail',
        'required' => true,
    )
);

flzlib_ui_components_renderer_assert(false !== strpos($field, 'type="email"'), 'E-Mail-Feld wurde nicht gerendert.');
flzlib_ui_components_renderer_assert(false !== strpos($field, 'required'), 'Pflichtfeld-Attribut fehlt.');

$editable_row = $renderer->editable_row(
    array(
        'id'    => 'demo-row-1',
        'form'  => array(
            'hidden' => array('record_id' => 1),
        ),
        'cells' => array(
            array(
                'view'  => 'AG Schach',
                'field' => array(
                    'type'     => 'text',
                    'name'     => 'title',
                    'label'    => 'Titel',
                    'value'    => 'AG Schach',
                    'required' => true,
                ),
            ),
        ),
        'details' => array(
			'editor' => array(
				'id'    => 'demo-row-note',
				'name'  => 'registration_note',
				'label' => 'Hinweis',
				'value' => '<p>Bitte beachten.</p>',
			),
            'fields' => array(
                array(
                    'type'  => 'email',
                    'name'  => 'contact',
                    'label' => 'Kontakt',
                    'value' => 'info@tagore-gymnasium.de',
                ),
            ),
        ),
        'save'  => array(
            'label' => 'Datensatz speichern',
            'attrs' => array('name' => 'save_record'),
        ),
        'extra_actions' => $renderer->button_delete(array('label' => 'Datensatz löschen', 'type' => 'button')),
    )
);

flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'data-flz-ui-editable-row'), 'Editable Row enthält kein Zeilen-Datenattribut.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'data-flz-ui-edit-row'), 'Editable Row enthält keinen Edit-Trigger.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'data-flz-ui-cancel-edit-row'), 'Editable Row enthält keinen Abbrechen-Trigger.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'form="demo-row-1-form"'), 'Editable Row bindet Felder nicht an das Zeilenformular.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'data-flz-ui-editable-details-for="demo-row-1"'), 'Editable Row rendert keine Detailzeile.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'name="registration_note"'), 'Editable Row rendert keinen Rich-Text-Editor in der Detailzeile.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'form="demo-row-1-form"'), 'Der Rich-Text-Editor ist nicht an das Zeilenformular gebunden.');
flzlib_ui_components_renderer_assert(false !== strpos($editable_row, 'data-flz-ui-editable-editor'), 'Der Rich-Text-Editor hat keinen deklarativen Synchronisationsmarker.');

$new_row = $renderer->editable_row(
    array(
        'id'         => 'demo-row-new',
        'new'        => true,
        'row_hidden' => true,
        'cells'      => array(
            array(
                'view'  => '',
                'field' => array('type' => 'text', 'name' => 'title', 'label' => 'Titel'),
            ),
        ),
        'save'       => array('label' => 'Datensatz speichern'),
    )
);

flzlib_ui_components_renderer_assert(false !== strpos($new_row, 'data-flz-ui-new-row'), 'Neue Editable Row ist nicht als Einfügezeile markiert.');
flzlib_ui_components_renderer_assert(false !== strpos($new_row, 'hidden'), 'Neue Editable Row ist nicht initial versteckt.');
flzlib_ui_components_renderer_assert(false !== strpos($new_row, 'is-editing'), 'Neue Editable Row startet nicht im Bearbeitungsmodus.');

$action_form = $renderer->action_form_button(
    array(
        'preset' => 'delete',
        'label'  => 'Datensatz löschen',
        'hidden' => array('record_id' => 7),
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($action_form, '<form'), 'Action Form rendert kein Formular.');
flzlib_ui_components_renderer_assert(false !== strpos($action_form, 'name="record_id"'), 'Action Form übernimmt Hidden Fields nicht.');
flzlib_ui_components_renderer_assert(false !== strpos($action_form, 'data-flz-ui-confirm='), 'Action Form übernimmt riskantes Button-Preset nicht.');
flzlib_ui_components_renderer_assert(false === strpos($action_form, 'onclick='), 'Action Form enthält weiterhin einen Inline-Handler.');

$unsafe_button = $renderer->button(
    array(
        'label' => 'Unsicher',
        'attrs' => array('onclick' => 'alert(document.cookie)', 'onfocus' => 'alert(1)'),
    )
);
flzlib_ui_components_renderer_assert(false === strpos($unsafe_button, 'onclick='), 'Ein frei übergebenes onclick-Attribut wurde gerendert.');
flzlib_ui_components_renderer_assert(false === strpos($unsafe_button, 'onfocus='), 'Ein frei übergebenes onfocus-Attribut wurde gerendert.');

$floating_panel = $renderer->floating_action_panel(
    array(
        'id'           => 'demo-registration',
        'title'        => 'Anmeldung',
        'button_label' => 'Zur Anmeldung',
        'content'      => '<form><input name="demo" value="1"></form>',
        'open'         => true,
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($floating_panel, 'flz-ui-floating-panel'), 'Floating Action Panel rendert keine Panel-Klasse.');
flzlib_ui_components_renderer_assert(false !== strpos($floating_panel, 'data-flz-ui-floating-panel-open'), 'Floating Action Panel rendert keinen Öffnen-Trigger.');
flzlib_ui_components_renderer_assert(false !== strpos($floating_panel, 'flz-ui-floating-panel__drawer'), 'Floating Action Panel rendert keinen Drawer.');
flzlib_ui_components_renderer_assert(false !== strpos($floating_panel, '<form><input name="demo"'), 'Floating Action Panel erhält Formular-HTML nicht.');
flzlib_ui_components_renderer_assert(false !== strpos($floating_panel, 'is-open'), 'Floating Action Panel übernimmt offenen Startzustand nicht.');

$csv_panel = $renderer->csv_panel(
    array(
        'title'  => 'CSV-Demo',
        'format' => 'Titel; Datum',
        'export' => array('href' => '#', 'label' => 'CSV herunterladen'),
        'upload' => array(
            'file_name'    => 'demo_csv',
            'button_label' => 'CSV importieren',
            'fields'       => array(
                array('type' => 'checkbox', 'name' => 'dry_run', 'label' => 'Datei nur prüfen', 'checked' => true),
            ),
            'button'       => array('hide_label' => false),
        ),
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, 'flz-ui-csv-panel'), 'CSV Panel rendert keine Panel-Klasse.');
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, 'type="file"'), 'CSV Panel rendert kein Dateifeld.');
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, 'multipart/form-data'), 'CSV Panel setzt kein Multipart-Formular.');
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, 'Datei nur prüfen'), 'CSV Panel rendert keine zusätzliche Prüfoption.');
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, 'name="dry_run"'), 'CSV Panel bindet die zusätzliche Prüfoption nicht an das Upload-Formular.');
flzlib_ui_components_renderer_assert(false !== strpos($csv_panel, '<span class="flz-ui-button__label">CSV importieren</span>'), 'CSV Panel kann den sichtbaren Text des Upload-Buttons nicht anfordern.');

$field_matrix = $renderer->field_matrix(
    array(
        'id'      => 'demo-matrix',
        'rows'    => array(array('active' => true, 'start' => '14:30')),
        'columns' => array(
            array('label' => 'Aktiv', 'field' => array('type' => 'checkbox', 'name' => 'rows[{index}][active]', 'label' => 'aktiv', 'checked_key' => 'active')),
            array('label' => 'Beginn', 'field' => array('type' => 'time', 'name' => 'rows[{index}][start]', 'value_key' => 'start', 'aria_label' => 'Beginn')),
        ),
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($field_matrix, 'data-flz-ui-field-matrix="demo-matrix"'), 'Field Matrix enthält kein Matrix-Datenattribut.');
flzlib_ui_components_renderer_assert(false !== strpos($field_matrix, 'data-flz-ui-field-matrix-template'), 'Field Matrix enthält keine Template-Zeile.');
flzlib_ui_components_renderer_assert(false !== strpos($field_matrix, 'data-flz-ui-add-matrix-row="demo-matrix"'), 'Field Matrix enthält keinen Plus-Trigger.');

$card = $renderer->card(
    array(
        'image_url' => 'https://example.test/demo.svg',
        'image_alt' => 'Demo-Karte',
        'title'     => 'AG Schach',
        'text'      => 'Kurzbeschreibung',
        'meta'      => array('Zeit' => '14:30'),
        'actions'   => array(array('href' => '#', 'label' => 'Details anzeigen')),
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($card, 'flz-ui-card'), 'Card rendert keine Kartenklasse.');
flzlib_ui_components_renderer_assert(false !== strpos($card, 'alt="Demo-Karte"'), 'Card übernimmt keinen Bild-Alternativtext.');
flzlib_ui_components_renderer_assert(false !== strpos($card, '<dt>Zeit</dt><dd>14:30</dd>'), 'Card rendert Metadaten nicht.');

$choice_card = $renderer->choice_card(
    array(
        'name'     => 'slot_id',
        'value'    => 4,
        'checked'  => true,
        'title'    => 'Slot wählen',
        'disabled' => true,
    )
);
flzlib_ui_components_renderer_assert(false !== strpos($choice_card, 'flz-ui-choice-card'), 'Choice Card rendert keine Auswahlkartenklasse.');
flzlib_ui_components_renderer_assert(false !== strpos($choice_card, 'type="radio"'), 'Choice Card rendert kein Radio Input.');
flzlib_ui_components_renderer_assert(false !== strpos($choice_card, 'data-disabled="true"'), 'Choice Card markiert deaktivierte Auswahl nicht.');

echo 'OK: flzlib_ui_components renderer smoke test' . PHP_EOL;
