<?php
/**
 * Test suite configuration.
 *
 * Do not edit for local use. Database settings come from environment
 * variables, which can be set in an untracked phpunit.xml. See tests/README.md.
 */

if ( ! function_exists( 'bp_docs_tests_env' ) ) {
	function bp_docs_tests_env( $name, $fallback ) {
		$value = getenv( $name );
		return false === $value ? $fallback : $value;
	}
}

define( 'ABSPATH', dirname( __DIR__ ) . '/vendor/roots/wordpress-no-content/' );

// WARNING: tables with the prefix below are DROPPED on every run.
define( 'DB_NAME', bp_docs_tests_env( 'WP_TESTS_DB_NAME', 'wp_test' ) );
define( 'DB_USER', bp_docs_tests_env( 'WP_TESTS_DB_USER', 'root' ) );
define( 'DB_PASSWORD', bp_docs_tests_env( 'WP_TESTS_DB_PASSWORD', '' ) );
define( 'DB_HOST', bp_docs_tests_env( 'WP_TESTS_DB_HOST', 'localhost' ) );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

$table_prefix = 'bpdocstests_';

define( 'WP_DEBUG', true );
define( 'WP_DEFAULT_THEME', 'default' );

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );
define( 'WP_PHP_BINARY', PHP_BINARY );

define( 'WPLANG', '' );
