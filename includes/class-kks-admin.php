<?php
if ( ! defined( 'ABSPATH' ) ) exit;

final class KKS_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	public function menu() {
		add_options_page(
			'Kuća Knjige Slider',
			'Kuća Knjige Slider',
			'manage_options',
			'kuca-knjige-slider',
			array( $this, 'page' )
		);
	}

	public function register_settings() {
		register_setting(
			'kks_settings_group',
			kks_option_key(),
			array( 'sanitize_callback' => array( $this, 'sanitize' ) )
		);
	}

	public function sanitize( $input ) {
		$defaults = kks_defaults();
		$out = array();

		$bool = function( $v ) { return (int) ( $v === '1' || $v === 1 || $v === true ); };

		$out['autoplay']    = $bool( $input['autoplay'] ?? $defaults['autoplay'] );
		$out['show_dots']   = $bool( $input['show_dots'] ?? $defaults['show_dots'] );
		$out['pause_hover'] = $bool( $input['pause_hover'] ?? $defaults['pause_hover'] );

		$out['interval']   = max( 2000, min( 20000, (int) ( $input['interval'] ?? $defaults['interval'] ) ) );
		$out['height']     = max( 220, min( 720, (int) ( $input['height'] ?? $defaults['height'] ) ) );
		$out['radius']     = max( 0, min( 40, (int) ( $input['radius'] ?? $defaults['radius'] ) ) );
		$out['max_width']  = max( 680, min( 1600, (int) ( $input['max_width'] ?? $defaults['max_width'] ) ) );
		$out['gap']        = max( 12, min( 60, (int) ( $input['gap'] ?? $defaults['gap'] ) ) );

		$slides_in = $input['slides'] ?? array();
		$slides_out = array();

		if ( is_array( $slides_in ) ) {
			foreach ( $slides_in as $row ) {
				if ( ! is_array( $row ) ) continue;

				$title = sanitize_text_field( $row['title'] ?? '' );
				$text  = sanitize_textarea_field( $row['text'] ?? '' );
				$bt    = sanitize_text_field( $row['button_text'] ?? '' );
				$bu    = esc_url_raw( $row['button_url'] ?? '' );
				$img   = esc_url_raw( $row['image_url'] ?? '' );

				$g1    = sanitize_text_field( $row['grad_start'] ?? '' );
				$g2    = sanitize_text_field( $row['grad_end'] ?? '' );
				if ( ! kks_is_hex_color( $g1 ) ) $g1 = '#b7791f';
				if ( ! kks_is_hex_color( $g2 ) ) $g2 = '#0b1220';

				// skip empty rows
				if ( $title === '' && $text === '' && $img === '' ) continue;

				$slides_out[] = array(
					'title'       => $title,
					'text'        => $text,
					'button_text' => $bt,
					'button_url'  => $bu,
					'image_url'   => $img,
					'grad_start'  => $g1,
					'grad_end'    => $g2,
				);
			}
		}

		if ( empty( $slides_out ) ) {
			$slides_out = $defaults['slides'];
		}

		$out['slides'] = $slides_out;

		return $out;
	}

	public function page() {
		if ( ! current_user_can( 'manage_options' ) ) return;

		$s = kks_get_settings();
		$opt = kks_option_key();

		?>
		<div class="wrap">
			<h1>Kuća Knjige Slider</h1>

			<p>Shortcode: <code>[kks_slider]</code> (atributi: <code>autoplay="1|0"</code>, <code>interval="6000"</code>).</p>

			<form method="post" action="options.php">
				<?php settings_fields( 'kks_settings_group' ); ?>

				<h2>General</h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">Autoplay</th>
						<td><label>
							<input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[autoplay]" value="1" <?php checked( (int) $s['autoplay'], 1 ); ?>>
							Uključi autoscroll
						</label></td>
					</tr>
					<tr>
						<th scope="row">Pause on hover</th>
						<td><label>
							<input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[pause_hover]" value="1" <?php checked( (int) $s['pause_hover'], 1 ); ?>>
							Pauziraj kad je miš preko slajdera
						</label></td>
					</tr>
					<tr>
						<th scope="row">Interval (ms)</th>
						<td><input type="number" min="2000" max="20000" step="500" name="<?php echo esc_attr( $opt ); ?>[interval]" value="<?php echo esc_attr( (string) $s['interval'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Visina (px)</th>
						<td><input type="number" min="220" max="720" step="10" name="<?php echo esc_attr( $opt ); ?>[height]" value="<?php echo esc_attr( (string) $s['height'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Rounded corners (px)</th>
						<td><input type="number" min="0" max="40" step="1" name="<?php echo esc_attr( $opt ); ?>[radius]" value="<?php echo esc_attr( (string) $s['radius'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Max width (px)</th>
						<td><input type="number" min="680" max="1600" step="10" name="<?php echo esc_attr( $opt ); ?>[max_width]" value="<?php echo esc_attr( (string) $s['max_width'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Gap (px)</th>
						<td><input type="number" min="12" max="60" step="1" name="<?php echo esc_attr( $opt ); ?>[gap]" value="<?php echo esc_attr( (string) $s['gap'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row">Dots</th>
						<td><label>
							<input type="checkbox" name="<?php echo esc_attr( $opt ); ?>[show_dots]" value="1" <?php checked( (int) $s['show_dots'], 1 ); ?>>
							Prikaži dots
						</label></td>
					</tr>
				</table>

				<h2>Slides</h2>

				<table class="widefat striped" id="kks-slides-table">
					<thead>
						<tr>
							<th>Naslov</th>
							<th>Tekst</th>
							<th>Dugme</th>
							<th>URL</th>
							<th>Slika URL (desno)</th>
							<th>Gradient start</th>
							<th>Gradient end</th>
							<th></th>
						</tr>
					</thead>
					<tbody>
					<?php foreach ( $s['slides'] as $i => $slide ) : ?>
						<tr>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][title]" value="<?php echo esc_attr( $slide['title'] ); ?>" style="width:100%"></td>
							<td><textarea name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][text]" rows="3" style="width:100%"><?php echo esc_textarea( $slide['text'] ); ?></textarea></td>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][button_text]" value="<?php echo esc_attr( $slide['button_text'] ); ?>" style="width:100%"></td>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][button_url]" value="<?php echo esc_attr( $slide['button_url'] ); ?>" style="width:100%"></td>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][image_url]" value="<?php echo esc_attr( $slide['image_url'] ); ?>" style="width:100%"></td>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][grad_start]" value="<?php echo esc_attr( $slide['grad_start'] ); ?>" style="width:120px"></td>
							<td><input type="text" name="<?php echo esc_attr( $opt ); ?>[slides][<?php echo (int) $i; ?>][grad_end]" value="<?php echo esc_attr( $slide['grad_end'] ); ?>" style="width:120px"></td>
							<td><button type="button" class="button kks-remove-slide">Remove</button></td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>

				<p>
					<button type="button" class="button" id="kks-add-slide">Add slide</button>
				</p>

				<?php submit_button(); ?>
			</form>
		</div>

		<script>
		(function(){
			const table = document.getElementById('kks-slides-table');
			const addBtn = document.getElementById('kks-add-slide');
			if(!table || !addBtn) return;

			function reindex(){
				const rows = table.querySelectorAll('tbody tr');
				rows.forEach((tr, i) => {
					tr.querySelectorAll('input,textarea').forEach(el => {
						el.name = el.name
							.replace(/\[slides\]\[\d+\]/, '[slides]['+i+']');
					});
				});
			}

			table.addEventListener('click', function(e){
				if(!e.target.classList.contains('kks-remove-slide')) return;
				const tr = e.target.closest('tr');
				if(tr) tr.remove();
				reindex();
			});

			addBtn.addEventListener('click', function(){
				const tbody = table.querySelector('tbody');
				const i = tbody.querySelectorAll('tr').length;

				const tr = document.createElement('tr');
				tr.innerHTML = `
					<td><input type="text" style="width:100%" name="<?php echo esc_js( $opt ); ?>[slides][${i}][title]" value=""></td>
					<td><textarea rows="3" style="width:100%" name="<?php echo esc_js( $opt ); ?>[slides][${i}][text]"></textarea></td>
					<td><input type="text" style="width:100%" name="<?php echo esc_js( $opt ); ?>[slides][${i}][button_text]" value=""></td>
					<td><input type="text" style="width:100%" name="<?php echo esc_js( $opt ); ?>[slides][${i}][button_url]" value=""></td>
					<td><input type="text" style="width:100%" name="<?php echo esc_js( $opt ); ?>[slides][${i}][image_url]" value=""></td>
					<td><input type="text" style="width:120px" name="<?php echo esc_js( $opt ); ?>[slides][${i}][grad_start]" value="#b7791f"></td>
					<td><input type="text" style="width:120px" name="<?php echo esc_js( $opt ); ?>[slides][${i}][grad_end]" value="#0b1220"></td>
					<td><button type="button" class="button kks-remove-slide">Remove</button></td>
				`;
				tbody.appendChild(tr);
			});
		})();
		</script>
		<?php
	}
}
