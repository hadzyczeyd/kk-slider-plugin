<?php
if ( ! defined( 'ABSPATH' ) ) exit;

final class KKS_Assets {
	private $enqueued = false;

	private function ver( $path ) {
		return file_exists( $path ) ? ( KKS_VERSION . '.' . filemtime( $path ) ) : KKS_VERSION;
	}

	public function enqueue_front() {
		if ( $this->enqueued ) return;
		$this->enqueued = true;

		$css_path = KKS_DIR . 'assets/slider.css';
		$js_path  = KKS_DIR . 'assets/slider.js';

		wp_enqueue_style(
			'kks-slider',
			KKS_URL . 'assets/slider.css',
			array(),
			$this->ver( $css_path )
		);

		wp_enqueue_script(
			'kks-slider',
			KKS_URL . 'assets/slider.js',
			array(),
			$this->ver( $js_path ),
			true
		);
	}
}
