<?php
if ( ! defined( 'ABSPATH' ) ) exit;

final class KKS_Shortcode {
	private $assets;

	public function __construct( KKS_Assets $assets ) {
		$this->assets = $assets;
		add_shortcode( 'kks_slider', array( $this, 'render' ) );
	}

	public function render( $atts ) {
		$this->assets->enqueue_front();

		$s = kks_get_settings();

		$atts = shortcode_atts(
			array(
				'autoplay' => (string) $s['autoplay'],
				'interval' => (string) $s['interval'],
			),
			(array) $atts,
			'kks_slider'
		);

		$autoplay = (int) $atts['autoplay'] === 1 ? 1 : 0;
		$interval = max( 2000, min( 20000, (int) $atts['interval'] ) );

		$height    = max( 220, min( 720, (int) $s['height'] ) );
		$radius    = max( 0, min( 40, (int) $s['radius'] ) );
		$max_width = max( 680, min( 1600, (int) $s['max_width'] ) );
		$gap       = max( 12, min( 60, (int) $s['gap'] ) );

		$slides = is_array( $s['slides'] ) ? $s['slides'] : array();
		if ( empty( $slides ) ) return '';

		ob_start();
		?>
		<div class="kks-slider"
		     data-autoplay="<?php echo esc_attr( (string) $autoplay ); ?>"
		     data-interval="<?php echo esc_attr( (string) $interval ); ?>"
		     data-dots="<?php echo esc_attr( (string) ( (int) $s['show_dots'] === 1 ? 1 : 0 ) ); ?>"
		     data-pause-hover="<?php echo esc_attr( (string) ( (int) $s['pause_hover'] === 1 ? 1 : 0 ) ); ?>"
		     style="<?php
				echo esc_attr(
					'--kks-h:' . $height . 'px;' .
					'--kks-radius:' . $radius . 'px;' .
					'--kks-maxw:' . $max_width . 'px;' .
					'--kks-gap:' . $gap . 'px;'
				);
		     ?>"
		>
			<div class="kks-track">
				<?php foreach ( $slides as $slide ) :
					$title = isset( $slide['title'] ) ? (string) $slide['title'] : '';
					$text  = isset( $slide['text'] ) ? (string) $slide['text'] : '';
					$bt    = isset( $slide['button_text'] ) ? (string) $slide['button_text'] : '';
					$bu    = isset( $slide['button_url'] ) ? (string) $slide['button_url'] : '';
					$img   = isset( $slide['image_url'] ) ? (string) $slide['image_url'] : '';
					$g1    = isset( $slide['grad_start'] ) ? (string) $slide['grad_start'] : '';
					$g2    = isset( $slide['grad_end'] ) ? (string) $slide['grad_end'] : '';

					if ( ! kks_is_hex_color( $g1 ) ) $g1 = '#b7791f';
					if ( ! kks_is_hex_color( $g2 ) ) $g2 = '#0b1220';
					?>
					<section class="kks-slide" style="<?php echo esc_attr( '--kks-g1:' . $g1 . ';--kks-g2:' . $g2 . ';' ); ?>">
						<div class="kks-inner">
							<div class="kks-content">
								<?php if ( $title !== '' ) : ?>
									<h2 class="kks-title"><?php echo esc_html( $title ); ?></h2>
								<?php endif; ?>

								<?php if ( $text !== '' ) : ?>
									<p class="kks-text"><?php echo esc_html( $text ); ?></p>
								<?php endif; ?>

								<?php if ( $bt !== '' && $bu !== '' ) : ?>
									<div class="kks-cta">
										<a class="kks-btn" href="<?php echo esc_url( $bu ); ?>">
											<?php echo esc_html( $bt ); ?>
										</a>
									</div>
								<?php endif; ?>
							</div>

							<div class="kks-media">
								<?php if ( $img !== '' ) : ?>
									<img class="kks-img" src="<?php echo esc_url( $img ); ?>" alt="">
								<?php endif; ?>
							</div>
						</div>
					</section>
				<?php endforeach; ?>
			</div>

			<button class="kks-prev" type="button" aria-label="Previous">‹</button>
			<button class="kks-next" type="button" aria-label="Next">›</button>

			<div class="kks-dots" aria-label="Slider navigation"></div>
		</div>
		<?php
		return ob_get_clean();
	}
}
