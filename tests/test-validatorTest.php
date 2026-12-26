<?php

namespace {

	class FlzlibUiValidatorTest extends \PHPUnit\Framework\TestCase {

		private function schema(): array {
			return array(
				'name'  => array( 'type' => 'text', 'label' => 'Name', 'required' => true, 'max_length' => 10 ),
				'email' => array( 'type' => 'email', 'label' => 'E-Mail', 'required' => true ),
				'rolle' => array( 'type' => 'text', 'label' => 'Rolle', 'choices' => array( 'a', 'b' ) ),
				'age'   => array( 'type' => 'int', 'label' => 'Alter', 'min' => 0, 'max' => 120 ),
			);
		}

		public function testValidInput() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array(
				'name'  => '  Anna  ',
				'email' => 'anna@example.org',
				'rolle' => 'a',
				'age'   => '42',
			), $this->schema() );

			$this->assertTrue( $r->is_valid() );
			$this->assertSame( array(), $r->errors() );
			$this->assertSame( 'Anna', $r->value( 'name' ) );
			$this->assertSame( '42', $r->value( 'age' ) );
		}

		public function testRequiredDeny() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array( 'email' => 'a@b.co' ), $this->schema() );
			$this->assertFalse( $r->is_valid() );
			$this->assertNotEmpty( $r->field_errors( 'name' ) );
			$this->assertStringContainsString( 'Pflichtfeld', $r->first_error( 'name' ) );
		}

		public function testEmailDeny() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array( 'name' => 'Anna', 'email' => 'keine-mail' ), $this->schema() );
			$this->assertFalse( $r->is_valid() );
			$this->assertNotEmpty( $r->field_errors( 'email' ) );
		}

		public function testChoicesDeny() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array(
				'name' => 'Anna', 'email' => 'a@b.co', 'rolle' => 'x',
			), $this->schema() );
			$this->assertFalse( $r->is_valid() );
			$this->assertNotEmpty( $r->field_errors( 'rolle' ) );
		}

		public function testRangeDeny() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array(
				'name' => 'Anna', 'email' => 'a@b.co', 'age' => 500,
			), $this->schema() );
			$this->assertFalse( $r->is_valid() );
			$this->assertNotEmpty( $r->field_errors( 'age' ) );

			$r2 = $v->validate( array(
				'name' => 'Dieser Name ist viel zu lang', 'email' => 'a@b.co',
			), $this->schema() );
			$this->assertNotEmpty( $r2->field_errors( 'name' ) );
		}

		public function testMissingOptionalFieldsAreNullAndValid() {
			$v = new \Flzlib_Ui_Components_Validator();
			$r = $v->validate( array( 'name' => 'Anna', 'email' => 'a@b.co' ), $this->schema() );
			$this->assertTrue( $r->is_valid() );
			$this->assertSame( '', $r->value( 'rolle' ) );
			$this->assertSame( 'default', $r->value( 'unbekannt', 'default' ) );
		}
	}
}
