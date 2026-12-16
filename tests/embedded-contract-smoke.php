<?php
/**
 * Embedded-Contract: flzlib_ui_components muss als vendored Kopie in ein
 * Fachplugin ladbar sein. Dabei darf die Demo-Admin-Seite nicht registriert
 * werden, Asset-Registrierung und Block-Kategorie muessen erhalten bleiben,
 * und die Asset-URL muss aus der eigenen Dateiposition abgeleitet werden.
 */

// Test-Exceptions werden ausschließlich von der CLI ausgewertet.
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped

if ( PHP_SAPI !== 'cli' ) {
    http_response_code( 404 );
    exit;
}

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['flzlib_ui_test_hooks'] = array();

function add_action( string $hook, $callback = null, int $priority = 10, int $accepted_args = 1 ): void
{
    $GLOBALS['flzlib_ui_test_hooks'][ $hook ][] = $callback;
}

function add_filter( string $hook, $callback = null, int $priority = 10, int $accepted_args = 1 ): void
{
    $GLOBALS['flzlib_ui_test_hooks'][ $hook ][] = $callback;
}

function plugin_dir_path( string $file ): string
{
    return dirname( $file ) . '/';
}

function plugin_dir_url( string $file ): string
{
    return 'https://example.test/plugins/' . basename( dirname( $file ) ) . '/';
}

// Marker-Stub: eine hartkodierte plugins_url()-URL muss im Test auffallen.
function plugins_url( string $path = '' ): string
{
    return 'PLUGINS_URL_MARKER:' . $path;
}

// Sentinel: Eine andere Kopie (Standalone-Plugin oder anderes Fachplugin) war zuerst.
define( 'FLZLIB_UI_COMPONENTS_VERSION', '0.2.1-rc.4' );
// Embedded-Modus: die Demo-Admin-Seite darf nicht registriert werden.
define( 'FLZLIB_UI_COMPONENTS_EMBEDDED', true );

set_error_handler( static function ( int $errno, string $errstr ): bool {
    throw new ErrorException( $errstr, $errno );
}, E_WARNING | E_NOTICE );

$main = dirname( __DIR__ ) . '/flz_ui_components.php';
require $main;

restore_error_handler();

$hooks = $GLOBALS['flzlib_ui_test_hooks'];
$failures = array();

if ( '0.2.1-rc.4' !== FLZLIB_UI_COMPONENTS_VERSION ) {
    $failures[] = 'FLZLIB_UI_COMPONENTS_VERSION wurde ueberschrieben.';
}
if ( isset( $hooks['admin_menu'] ) ) {
    $failures[] = 'Embedded-Modus registriert die Demo-Admin-Seite.';
}
if ( ! isset( $hooks['wp_enqueue_scripts'] ) || ! isset( $hooks['admin_enqueue_scripts'] ) ) {
    $failures[] = 'Asset-Registrierung fehlt nach dem Laden.';
}
if ( ! isset( $hooks['block_categories_all'] ) ) {
    $failures[] = 'Block-Kategorie fehlt nach dem Laden.';
}
if ( FLZLIB_UI_COMPONENTS_URL !== plugin_dir_url( $main ) || str_starts_with( FLZLIB_UI_COMPONENTS_URL, 'PLUGINS_URL_MARKER:' ) ) {
    $failures[] = 'FLZLIB_UI_COMPONENTS_URL wird nicht aus der eigenen Dateiposition abgeleitet.';
}
if ( ! function_exists( 'flzlib_ui' ) || ! function_exists( 'flzlib_ui_validate' ) ) {
    $failures[] = 'Globale UI-Funktionen fehlen nach dem Laden.';
}
if ( ! class_exists( 'Flzlib_Ui_Components_Renderer' ) ) {
    $failures[] = 'Renderer-Klasse fehlt nach dem Laden.';
}

if ( $failures ) {
    throw new RuntimeException( implode( ' ', $failures ) );
}

echo "OK: flzlib_ui_components embedded contract smoke test\n";
