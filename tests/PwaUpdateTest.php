<?php
use PHPUnit\Framework\TestCase;
use Sy\Component\Html\Page;
use Sy\Component\Web\PwaUpdate;

class PwaUpdateTest extends TestCase {

	public function testLoadsTheWebComponentFromTheCdn() {
		$html = $this->render(array('swpath' => '/js/mysw.js'));
		$this->assertStringContainsString('<script type="module" src="https://cdn.jsdelivr.net/npm/@pwabuilder/pwaupdate" crossorigin="anonymous" defer></script>', $html);
	}

	public function testPassesThePropertiesAsAttributes() {
		$html = $this->render(array('swpath' => '/js/mysw.js'));
		$this->assertStringContainsString('<pwa-update swpath="/js/mysw.js"></pwa-update>', $html);
	}

	public function testRendersWithoutProperties() {
		$html = $this->render(array());
		$this->assertStringContainsString('<pwa-update></pwa-update>', $html);
	}

	public function testPassesEveryProperty() {
		$html = $this->render(array('swpath' => '/sw.js', 'class' => 'd-none'));
		$this->assertStringContainsString('<pwa-update swpath="/sw.js" class="d-none"></pwa-update>', $html);
	}

	public function testRendersTheLoaderBeforeTheElement() {
		$html = $this->render(array('swpath' => '/js/mysw.js'));
		$this->assertLessThan(strpos($html, '<pwa-update'), strpos($html, '@pwabuilder/pwaupdate'));
	}

	private function render(array $properties) {
		$page = new Page();
		$page->addBody(new PwaUpdate($properties));
		return strval($page);
	}

}
