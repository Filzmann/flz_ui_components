<?php
/**
 * Standalone-Contract: Als eigenes Plugin registriert flz_ui_components die
 * Demo-Admin-Seite, die Asset-Registrierung und die Block-Kategorie, und die
 * Asset-URL entspricht weiterhin plugins_url('flz_ui_components/').
 */

// Test-Exceptions werden ausschließlich von der CLI ausgewertet.
// phpcs:disable WordPress.Security.EscapeOutput.ExceptionNotEscaped

if ( PHP_SAPI !== 'cli' ) {
    http_response_code( 404 );
    exit;
}

define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['flz_ui_test_hooks'] = array();

function add_action( string $hook, $callback = null, int $priority = 10, int $accepted_args = 1 ): void
{
    $GLOBALS['flz_ui_test_hooks'][ $hook ][] = $callback;
}

function add_filter( string $hook, $callback = null, int $priority = 10, int $accepted_args = 1 ): void
{
    $GLOBALS['flz_ui_test_hooks'][ $hook ][] = $callback;
}

function plugin_dir_path( string $file ): string
{
    return dirname( $file ) . '/';
}

function plugin_dir_url( string $file ): string
{
    return 'https://example.test/plugins/' . basename( dirname( $file ) ) . '/';
}

function plugins_url( string $path = '' ): string
{
    return 'https://example.test/plugins/' . ltrim( $path, '/' );
}

$main = dirname( __DIR__ ) . '/flz_ui_components.php';
require $main;

$hooks = $GLOBALS['flz_ui_test_hooks'];
$failures = array();

if ( '0.2.1-rc.4' !== FLZ_UI_COMPONENTS_VERSION ) {
    $failures[] = 'FLZ_UI_COMPONENTS_VERSION ist nach dem Laden nicht 0.2.1-rc.4.';
}
if ( ! isset( $hooks['admin_menu'] ) || ! in_array( 'flz_ui_components_register_admin_demo_page', $hooks['admin_menu'], true ) ) {
    $failures[] = 'Standalone-Modus registriert die Demo-Admin-Seite nicht.';
}
if ( ! isset( $hooks['wp_enqueue_scripts'] ) || ! isset( $hooks['admin_enqueue_scripts'] ) ) {
    $failures[] = 'Asset-Registrierung fehlt nach dem Laden.';
}
if ( ! isset( $hooks['block_categories_all'] ) ) {
    $failures[] = 'Block-Kategorie fehlt nach dem Laden.';
}
// plugin_dir_url() am Hauptfile entspricht plugins_url('flz_ui_components/').
if ( FLZ_UI_COMPONENTS_URL !== plugins_url( 'flz_ui_components/' ) || ! str_ends_with( FLZ_UI_COMPONENTS_URL, '/flz_ui_components/' ) ) {
    $failures[] = 'FLZ_UI_COMPONENTS_URL weicht im Standalone-Modus von plugins_url ab.';
}
if ( FLZ_UI_COMPONENTS_DIR !== plugin_dir_path( $main ) ) {
    $failures[] = 'FLZ_UI_COMPONENTS_DIR wird nicht aus der eigenen Dateiposition abgeleitet.';
}
if ( ! function_exists( 'flz_ui' ) ) {
    $failures[] = 'flz_ui() fehlt nach dem Laden.';
}

if ( $failures ) {
    throw new RuntimeException( implode( ' ', $failures ) );
}

echo "OK: flz_ui_components standalone hooks smoke test\n";
