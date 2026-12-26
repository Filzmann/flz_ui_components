<?php

namespace {

	class FlzlibUiRendererEscapingTest extends \PHPUnit\Framework\TestCase {

		private function renderer(): \Flzlib_Ui_Components_Renderer {
			return new \Flzlib_Ui_Components_Renderer();
		}

		public function testButtonEscapesLabel() {
			$html = $this->renderer()->button( array( 'label' => '<script>alert(1)</script>' ) );
			$this->assertStringNotContainsString( '<script>', $html );
			$this->assertStringContainsString( '&lt;script&gt;', $html );
		}

		public function testNoticeWrapsMessage() {
			$html = $this->renderer()->notice( 'Hallo', 'success' );
			$this->assertStringContainsString( 'flz-ui-notice--success', $html );
			$this->assertStringContainsString( 'Hallo', $html );
			$this->assertStringContainsString( 'role="status"', $html );
		}

		public function testUnknownButtonPresetThrows() {
			$this->expectException( \InvalidArgumentException::class );
			$this->renderer()->button( array( 'preset' => 'gibts-nicht' ) );
		}

		public function testTextFieldEscapesValueAndLabel() {
			$html = $this->renderer()->field( array(
				'type'  => 'text',
				'name'  => 'x',
				'label' => '<b>Label</b>',
				'value' => '"><script>alert(1)</script>',
			) );
			$this->assertStringNotContainsString( '<script>', $html );
			$this->assertStringNotContainsString( '<b>Label</b>', $html );
			$this->assertStringContainsString( '&lt;b&gt;Label&lt;/b&gt;', $html );
		}
	}
}
