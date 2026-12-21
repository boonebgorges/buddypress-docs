<?php
/**
 * PHPUnit bootstrap.
 *
 * WordPress, the WordPress test library, and BuddyPress are all installed by
 * Composer. See tests/README.md.
 */

$bp_docs_root = dirname( __DIR__ );

if ( ! file_exists( $bp_docs_root . '/vendor/wp-phpunit/wp-phpunit/includes/functions.php' ) ) {
	echo "Test dependencies not found. Run 'composer install' first.\n";
	exit( 1 );
}

require_once $bp_docs_root . '/vendor/autoload.php';

/*
 * These are environment variables because WordPress and BuddyPress are each
 * installed in a separate PHP process. WP_TESTS_DIR is set unconditionally, so
 * that a value meant for another project's test suite is not picked up.
 */
putenv( 'WP_PHPUNIT__TESTS_CONFIG=' . __DIR__ . '/wp-tests-config.php' );
putenv( 'WP_TESTS_DIR=' . $bp_docs_root . '/vendor/wp-phpunit/wp-phpunit' );

define( 'BP_TESTS_DIR', $bp_docs_root . '/vendor/buddypress/buddypress-src/tests/phpunit/' );

require_once BP_TESTS_DIR . 'includes/define-constants.php';
require_once WP_TESTS_DIR . '/includes/functions.php';

function _bootstrap_bpdocs() {
	// Make sure BP is installed and loaded first
	require BP_TESTS_DIR . 'includes/loader.php';

	// Then load BP Docs
	require dirname( __DIR__ ) . '/loader.php';
}
tests_add_filter( 'muplugins_loaded', '_bootstrap_bpdocs' );

// We need pretty permalinks for some tests
function _set_permalinks() {
	update_option( 'permalink_structure', '/%year%/%monthnum%/%day%/%postname%/' );
}
tests_add_filter( 'init', '_set_permalinks', 1 );

// We need pretty permalinks for some tests
function _flush() {
	flush_rewrite_rules();
}
tests_add_filter( 'init', '_flush', 1000 );

require WP_TESTS_DIR . '/includes/bootstrap.php';

// Load the BP-specific testing tools
require BP_TESTS_DIR . 'includes/testcase.php';

// include our testcase
require __DIR__ . '/bp-docs-testcase.php';
