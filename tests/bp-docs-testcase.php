<?php

class BP_Docs_TestCase extends BP_UnitTestCase {
	public $old_current_user;

	function set_up() {
		parent::set_up();

		require_once( dirname(__FILE__) . '/factory.php' );
		$this->factory->doc = new BP_Docs_UnitTest_Factory_For_Doc( $this->factory );

		$this->old_current_user = get_current_user_id();
	}

	public function tear_down() {
		parent::tear_down();
		$this->set_current_user( $this->old_current_user );
	}
}
