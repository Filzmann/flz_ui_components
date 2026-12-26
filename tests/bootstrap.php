<?php
/**
 * PHPUnit-Bootstrap: lädt die UI-Bibliothek ohne laufende WordPress-Instanz.
 * Fehlende WP-Hilfsfunktionen werden als no-op- bzw. Minimal-Stubs definiert.
 *
 * @package flzlib_ui_components
 */

error_reporting( E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/tmp/' );
}

if ( ! function_exists( 'register_activation_hook' ) ) {
	function register_activation_hook(): void {}
}
if ( ! function_exists( 'register_deactivation_hook' ) ) {
	function register_deactivation_hook(): void {}
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action(): void {}
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter(): void {}
}
if ( ! function_exists( 'plugin_dir_path' ) ) {
	function plugin_dir_path( string $file ): string {
		return dirname( $file ) . '/';
	}
}
if ( ! function_exists( 'plugin_dir_url' ) ) {
	function plugin_dir_url( string $file ): string {
		return 'https://example.test/plugins/' . basename( dirname( $file ) ) . '/';
	}
}
if ( ! function_exists( 'wp_register_style' ) ) {
	function wp_register_style() {}
}
if ( ! function_exists( 'wp_register_script' ) ) {
	function wp_register_script() {}
}
if ( ! function_exists( 'wp_enqueue_style' ) ) {
	function wp_enqueue_style() {}
}
if ( ! function_exists( 'wp_enqueue_script' ) ) {
	function wp_enqueue_script() {}
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES );
	}
}
if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES );
	}
}
if ( ! function_exists( 'esc_textarea' ) ) {
	function esc_textarea( $text ) {
		return htmlspecialchars( (string) $text, ENT_QUOTES );
	}
}
if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ) {
		return (string) $url;
	}
}
if ( ! function_exists( 'wp_kses_post' ) ) {
	function wp_kses_post( $content ) {
		return (string) $content;
	}
}
if ( ! function_exists( 'selected' ) ) {
	function selected( $a, $b, $echo = true ) {
		return $a == $b ? " selected='selected'" : '';
	}
}
if ( ! function_exists( 'disabled' ) ) {
	function disabled( $a, $b, $echo = true ) {
		return $a == $b ? " disabled='disabled'" : '';
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $value ) {
		return is_scalar( $value ) ? trim( strip_tags( (string) $value ) ) : '';
	}
}
if ( ! function_exists( 'sanitize_email' ) ) {
	function sanitize_email( $value ) {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
if ( ! function_exists( 'is_email' ) ) {
	function is_email( $email ) {
		return is_string( $email ) && (bool) filter_var( $email, FILTER_VALIDATE_EMAIL );
	}
}
if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) {
		return $value;
	}
}
if ( ! function_exists( 'wp_strip_all_tags' ) ) {
	function wp_strip_all_tags( $text ) {
		return strip_tags( (string) $text );
	}
}

require_once dirname( __DIR__ ) . '/flz_ui_components.php';
