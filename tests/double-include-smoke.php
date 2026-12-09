<?php
/**
 * Doppel-Include-Contract: Zwei Kopien der Bibliothek über verschiedene Pfade
 * (Standalone-Plugin plus vendored Kopie in einem Fachplugin) duerfen in einem
 * Request nicht kollidieren. Simuliert durch doppeltes require desselben Files.
 */

// Test-Exceptions werden ausschließlich von der CLI ausgewertet.
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped

if ( PHP_SAPI !== 'cli' ) {
    http_response_code( 404 );
    exit;
}

define( 'ABSPATH', __DIR__ . '/' );

function add_action(): void {}
function add_filter(): void {}
function plugin_dir_path( string $file ): string
{
    return dirname( $file ) . '/';
}
function plugin_dir_url( string $file ): string
{
    return 'https://example.test/plugins/' . basename( dirname( $file ) ) . '/';
}

$main = dirname( __DIR__ ) . '/flz_ui_components.php';

require $main; // Kopie A
require $main; // Kopie B (simulierter zweiter Pfad)

$failures = array();

if ( '0.2.1-rc.4' !== FLZ_UI_COMPONENTS_VERSION ) {
    $failures[] = 'FLZ_UI_COMPONENTS_VERSION ist nach Doppel-Include nicht 0.2.1-rc.4.';
}
if ( ! class_exists( 'Flz_Ui_Components_Renderer' ) || ! class_exists( 'Flz_Ui_Components_Validator' ) ) {
    $failures[] = 'Klassen fehlen nach Doppel-Include.';
}
if ( ! function_exists( 'flz_ui' ) || ! function_exists( 'flz_ui_validate' ) || ! function_exists( 'flz_ui_register_shortcode_block' ) ) {
    $failures[] = 'Globale Funktionen fehlen nach Doppel-Include.';
}

if ( $failures ) {
    throw new RuntimeException( implode( ' ', $failures ) );
}

echo "OK: flz_ui_components double include smoke test\n";
