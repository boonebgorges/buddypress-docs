<?php

/**
 * Request data must not be executed as shortcodes when Docs templates are run
 * through do_shortcode() by BuddyPress theme compatibility.
 *
 * @group shortcodes
 */
class BP_Docs_Tests_Shortcode_Injection extends BP_Docs_TestCase {
	const PAYLOAD = '[bp_docs_probe foo=bar]';

	protected $probe_count = 0;
	protected $old_get;
	protected $old_request;

	public function set_up() {
		parent::set_up();

		$this->old_get     = $_GET;
		$this->old_request = $_REQUEST;
		$this->probe_count = 0;

		add_shortcode( 'bp_docs_probe', array( $this, 'probe' ) );
	}

	public function tear_down() {
		remove_shortcode( 'bp_docs_probe' );
		set_query_var( 's', '' );

		$_GET     = $this->old_get;
		$_REQUEST = $this->old_request;

		parent::tear_down();
	}

	public function probe() {
		$this->probe_count++;
		return 'PROBE_OUTPUT';
	}

	/**
	 * Counts executions, because WP can run a shortcode in an attribute and then discard its output.
	 */
	protected function assertNoShortcodeRun( $html ) {
		$this->assertStringContainsString( 'bp_docs_probe foo=bar', $html );

		// Content can be passed through do_shortcode() more than once.
		$html = do_shortcode( do_shortcode( $html ) );

		$this->assertSame( 0, $this->probe_count );
		$this->assertStringNotContainsString( 'PROBE_OUTPUT', $html );

		// Visitors should still see what they typed.
		$this->assertStringContainsString( self::PAYLOAD, html_entity_decode( $html ) );
	}

	public function test_search_term_in_info_header() {
		$_GET['s']     = self::PAYLOAD;
		$_REQUEST['s'] = self::PAYLOAD;

		$message = bp_docs_search_term_filter_text( array(), bp_docs_get_current_filters() );

		$this->assertNoShortcodeRun( implode( '', $message ) );
	}

	public function test_search_term_in_search_field() {
		set_query_var( 's', self::PAYLOAD );

		ob_start();
		BP_Docs_Component::filter_markup();
		$html = ob_get_clean();

		$this->assertNoShortcodeRun( $html );
	}

	public function test_tag_link() {
		$_REQUEST['bpd_tag'] = 'foo,' . self::PAYLOAD;

		$filters = bp_docs_get_current_filters();

		$this->assertNoShortcodeRun( bp_docs_get_tag_link( array( 'tag' => $filters['tags'][1] ) ) );
	}

	public function test_create_title() {
		$_GET['create_title'] = self::PAYLOAD;

		ob_start();
		bp_docs_edit_doc_title();
		$title = ob_get_clean();

		$this->assertNoShortcodeRun( '<input type="text" value="' . $title . '" />' );
	}
}
