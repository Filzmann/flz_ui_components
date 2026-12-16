<?php
/**
 * Smoke-Test für flzlib_ui_components_kses_html(): die Allowlist muss
 * Formularelemente und Inline-SVG erlauben, Event-Handler (on*) aber
 * weiterhin verbieten. wp_kses wird hier gestubbt, damit der Test ohne
 * vollem WordPress laeuft; die echte kses-Verarbeitung wird in der CI über
 * den Clean-Install- und Plugin-Check-Lauf geprüft.
 */

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/../../');
}

$GLOBALS['flz_kses_captured_allowed'] = null;

if (!function_exists('wp_kses_allowed_html')) {
    function wp_kses_allowed_html($context)
    {
        if ('post' !== $context) {
            return array();
        }

        return array(
            'div' => array(
                'class' => true,
                'id'    => true,
                'style' => true,
                'title' => true,
                'role'  => true,
                'data-*' => true,
                'aria-*' => true,
            ),
            'span' => array('class' => true),
            'b'    => array(),
        );
    }
}

if (!function_exists('wp_kses')) {
    function wp_kses($html, $allowed)
    {
        $GLOBALS['flz_kses_captured_allowed'] = $allowed;

        return $html;
    }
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

if (!function_exists('apply_filters')) {
    function apply_filters($hook, $value)
    {
        return $value;
    }
}

if (!function_exists('add_action')) {
    function add_action()
    {
    }
}

if (!function_exists('add_filter')) {
    function add_filter()
    {
    }
}

if (!function_exists('plugin_dir_path')) {
    function plugin_dir_path($file)
    {
        return dirname($file) . '/';
    }
}

if (!function_exists('plugin_dir_url')) {
    function plugin_dir_url($file)
    {
        return 'https://example.test/wp-content/plugins/flz_ui_components/';
    }
}

require_once __DIR__ . '/../flz_ui_components.php';

function flz_kses_assert($condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
}

$allowed = flzlib_ui_components_kses_allowed_html();
flz_kses_assert(is_array($allowed) && count($allowed) > 0, 'Allowlist wurde nicht zurückgegeben.');

foreach (array('form', 'input', 'select', 'option', 'textarea', 'button', 'label') as $tag) {
    flz_kses_assert(isset($allowed[$tag]), "Formular-Tag fehlt in der Allowlist: $tag");
    flz_kses_assert(isset($allowed[$tag]['name']) || 'label' === $tag, "Tag $tag erlaubt kein name-Attribut.");
}

foreach (array('svg', 'path', 'title', 'g', 'circle', 'rect') as $tag) {
    flz_kses_assert(isset($allowed[$tag]), "SVG-Tag fehlt in der Allowlist: $tag");
}
flz_kses_assert(isset($allowed['svg']['viewbox']), 'viewBox (klein) fehlt an svg.');
flz_kses_assert(isset($allowed['path']['d']), 'Pfad-Attribut d fehlt an path.');

foreach ($allowed as $tag => $attributes) {
    foreach (array_keys($attributes) as $attribute) {
        flz_kses_assert('on' !== substr($attribute, 0, 2), "Event-Handler-Attribut in Allowlist: $tag $attribute");
    }
}

echo "kses-helper-smoke OK\n";
