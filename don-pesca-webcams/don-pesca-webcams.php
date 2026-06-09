<?php
/**
 * Plugin Name: Don Pesca Webcams
 * Plugin URI: https://donpesca.local
 * Description: Visor de webcams maritimas de Euskadi con shortcode y gestion desde el panel de WordPress.
 * Version: 1.1.0
 * Author: Codex
 * License: GPL-2.0-or-later
 * Text Domain: don-pesca-webcams
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Don_Pesca_Webcams_Plugin {
	const OPTION_KEY = 'don_pesca_webcams';
	const MENU_SLUG  = 'don-pesca-webcams';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'handle_admin_post' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_front_assets' ) );
		add_shortcode( 'don_pesca_webcam_viewer', array( __CLASS__, 'render_shortcode' ) );
		register_activation_hook( __FILE__, array( __CLASS__, 'activate' ) );
	}

	public static function activate() {
		$current = get_option( self::OPTION_KEY, null );
		if ( null === $current || ! is_array( $current ) || empty( $current ) ) {
			update_option( self::OPTION_KEY, self::get_default_webcams() );
			return;
		}

		update_option(
			self::OPTION_KEY,
			array_values( array_map( array( __CLASS__, 'normalize_webcam' ), $current ) )
		);
	}

	private static function get_default_webcams() {
		return array(
			array(
				'id'           => 'donostia-concha',
				'label'        => 'Donostia - Playa de La Concha',
				'territory'    => 'Gipuzkoa',
				'municipality' => 'Donostia / San Sebastian',
				'type'         => 'Playa',
				'player_type'  => 'hls',
				'media_url'    => 'https://58f14c0895a20.streamlock.net:443/camaramar/GIP_kontxa_169.stream/playlist.m3u8',
				'poster_url'   => 'https://www.noradoa.com/wordpress/wp-content/uploads/2020/04/webcam-playa-concha-donostia-1.jpg',
				'source_url'   => 'https://www.noradoa.com/webcam-playa-concha-donostia/',
				'notes'        => 'HLS directo extraido de Noradoa/Camaramar.',
				'is_default'   => 1,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'donostia-zurriola',
				'label'        => 'Donostia - Playa de La Zurriola',
				'territory'    => 'Gipuzkoa',
				'municipality' => 'Donostia / San Sebastian',
				'type'         => 'Playa / surf',
				'player_type'  => 'hls',
				'media_url'    => 'https://58f14c0895a20.streamlock.net:443/camaramar/GIP_zurriola_169.stream/playlist.m3u8',
				'poster_url'   => 'https://www.noradoa.com/wordpress/wp-content/uploads/2020/04/webcam-playa-zurriola-donostia-1.jpg',
				'source_url'   => 'https://www.noradoa.com/webcam-playa-zurriola-donostia/',
				'notes'        => 'HLS directo extraido de Noradoa/Camaramar.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'hondarribia-club-nautico',
				'label'        => 'Hondarribia - Club Nautico',
				'territory'    => 'Gipuzkoa',
				'municipality' => 'Hondarribia / Hendaia',
				'type'         => 'Puerto / playa',
				'player_type'  => 'iframe',
				'media_url'    => 'https://www.webcam-hd.fr/club-nautico-hondarribia/Hondarribia.php',
				'poster_url'   => '',
				'source_url'   => 'https://cnh-hib.org/es/club/webcam-Hondarribia',
				'notes'        => 'Pagina minima de reproductor del Club Nautico. No es la pagina completa.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'hendaye-club-nautico',
				'label'        => 'Hendaia - Vista desde Club Nautico',
				'territory'    => 'Gipuzkoa / Iparralde',
				'municipality' => 'Hondarribia / Hendaia',
				'type'         => 'Puerto / playa',
				'player_type'  => 'iframe',
				'media_url'    => 'https://www.webcam-hd.fr/club-nautico-hondarribia/Hendaye.php',
				'poster_url'   => '',
				'source_url'   => 'https://cnh-hib.org/es/club/webcam-Hondarribia',
				'notes'        => 'Segunda camara del Club Nautico.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'lekeitio-puerto',
				'label'        => 'Lekeitio - Puerto',
				'territory'    => 'Bizkaia',
				'municipality' => 'Lekeitio',
				'type'         => 'Puerto',
				'player_type'  => 'youtube',
				'media_url'    => 'KTvzATgyRik',
				'poster_url'   => 'https://cdn.skylinewebcams.com/social3891.jpg',
				'source_url'   => 'https://www.skylinewebcams.com/es/webcam/espana/comunidad-autonoma-vasca/biscay/lequeitio.html',
				'notes'        => 'ID de YouTube extraido de Skyline.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'puente-bizkaia',
				'label'        => 'Getxo / Portugalete - Puente Bizkaia',
				'territory'    => 'Bizkaia',
				'municipality' => 'Sestao / Getxo / Portugalete',
				'type'         => 'Ria / puerto',
				'player_type'  => 'hls',
				'media_url'    => 'https://www.skylinewebcams.com/es/webcam/espana/comunidad-autonoma-vasca/biscay/livee.m3u8',
				'poster_url'   => 'https://cdn.skylinewebcams.com/social2608.jpg',
				'source_url'   => 'https://www.skylinewebcams.com/es/webcam/espana/comunidad-autonoma-vasca/biscay/sestao-puente-bizkaia-ria-de-bilbao.html',
				'notes'        => 'HLS detectado en Skyline. Esta fuente puede cambiar y requerir revision manual.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
			array(
				'id'           => 'donostia-concha-skyline',
				'label'        => 'Donostia - La Concha (Skyline)',
				'territory'    => 'Gipuzkoa',
				'municipality' => 'Donostia / San Sebastian',
				'type'         => 'Playa',
				'player_type'  => 'youtube',
				'media_url'    => 'AtW38Iy9FDU',
				'poster_url'   => 'https://cdn.skylinewebcams.com/social5068.jpg',
				'source_url'   => 'https://www.skylinewebcams.com/es/webcam/espana/comunidad-autonoma-vasca/san-sebastian/playa-la-concha.html',
				'notes'        => 'Alternativa YouTube de Skyline.',
				'is_default'   => 0,
				'is_enabled'   => 1,
			),
		);
	}

	public static function register_admin_page() {
		add_menu_page(
			'Don Pesca Webcams',
			'Don Pesca Webcams',
			'manage_options',
			self::MENU_SLUG,
			array( __CLASS__, 'render_admin_page' ),
			'dashicons-video-alt3',
			58
		);
	}

	public static function enqueue_front_assets() {
		wp_register_style(
			'don-pesca-webcams',
			plugin_dir_url( __FILE__ ) . 'assets/css/don-pesca-webcams.css',
			array(),
			'1.1.0'
		);
		wp_register_script(
			'hls-js',
			'https://cdn.jsdelivr.net/npm/hls.js@1.5.18/dist/hls.min.js',
			array(),
			'1.5.18',
			true
		);
		wp_register_script(
			'don-pesca-webcams',
			plugin_dir_url( __FILE__ ) . 'assets/js/don-pesca-webcams.js',
			array( 'hls-js' ),
			'1.1.0',
			true
		);
	}

	public static function enqueue_admin_assets( $hook_suffix ) {
		if ( 'toplevel_page_' . self::MENU_SLUG !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'don-pesca-webcams-admin',
			plugin_dir_url( __FILE__ ) . 'assets/css/don-pesca-webcams.css',
			array(),
			'1.1.0'
		);
		wp_enqueue_script(
			'don-pesca-webcams-admin',
			plugin_dir_url( __FILE__ ) . 'assets/js/don-pesca-webcams.js',
			array(),
			'1.1.0',
			true
		);
	}

	private static function get_webcams() {
		$webcams = get_option( self::OPTION_KEY, array() );
		if ( ! is_array( $webcams ) ) {
			return array();
		}

		return array_values(
			array_filter(
				array_map( array( __CLASS__, 'normalize_webcam' ), $webcams ),
				static function ( $webcam ) {
					return ! empty( $webcam['id'] ) && ! empty( $webcam['label'] ) && ! empty( $webcam['source_url'] ) && ! empty( $webcam['media_url'] );
				}
			)
		);
	}

	private static function normalize_webcam( $webcam ) {
		$legacy_media_url = '';
		$legacy_player    = 'iframe';

		if ( ! empty( $webcam['embed_url'] ) && empty( $webcam['media_url'] ) ) {
			$legacy_media_url = esc_url_raw( (string) $webcam['embed_url'] );
		}

		if ( ! empty( $webcam['source_url'] ) && empty( $webcam['media_url'] ) && empty( $legacy_media_url ) ) {
			$legacy_media_url = esc_url_raw( (string) $webcam['source_url'] );
		}

		$player_type = isset( $webcam['player_type'] ) ? sanitize_key( (string) $webcam['player_type'] ) : $legacy_player;
		if ( ! in_array( $player_type, self::get_player_types(), true ) ) {
			$player_type = $legacy_player;
		}

		$media_url = isset( $webcam['media_url'] ) ? trim( (string) $webcam['media_url'] ) : $legacy_media_url;
		if ( 'youtube' === $player_type ) {
			$media_url = preg_replace( '/[^A-Za-z0-9_-]/', '', $media_url );
		} else {
			$media_url = esc_url_raw( $media_url );
		}

		return array(
			'id'           => sanitize_title( isset( $webcam['id'] ) ? (string) $webcam['id'] : wp_generate_uuid4() ),
			'label'        => sanitize_text_field( isset( $webcam['label'] ) ? (string) $webcam['label'] : '' ),
			'territory'    => sanitize_text_field( isset( $webcam['territory'] ) ? (string) $webcam['territory'] : '' ),
			'municipality' => sanitize_text_field( isset( $webcam['municipality'] ) ? (string) $webcam['municipality'] : '' ),
			'type'         => sanitize_text_field( isset( $webcam['type'] ) ? (string) $webcam['type'] : '' ),
			'player_type'  => $player_type,
			'media_url'    => $media_url,
			'poster_url'   => esc_url_raw( isset( $webcam['poster_url'] ) ? (string) $webcam['poster_url'] : '' ),
			'source_url'   => esc_url_raw( isset( $webcam['source_url'] ) ? (string) $webcam['source_url'] : '' ),
			'notes'        => sanitize_textarea_field( isset( $webcam['notes'] ) ? (string) $webcam['notes'] : '' ),
			'is_default'   => empty( $webcam['is_default'] ) ? 0 : 1,
			'is_enabled'   => empty( $webcam['is_enabled'] ) ? 0 : 1,
		);
	}

	private static function get_player_types() {
		return array( 'hls', 'youtube', 'image', 'iframe' );
	}

	public static function handle_admin_post() {
		if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}

		if ( empty( $_POST['don_pesca_webcams_action'] ) || 'save_webcams' !== $_POST['don_pesca_webcams_action'] ) {
			return;
		}

		check_admin_referer( 'don_pesca_save_webcams' );

		$rows     = isset( $_POST['webcams'] ) && is_array( $_POST['webcams'] ) ? wp_unslash( $_POST['webcams'] ) : array();
		$webcams  = array();
		$defaults = 0;

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}

			$webcam = self::normalize_webcam( $row );
			if ( empty( $webcam['label'] ) || empty( $webcam['source_url'] ) || empty( $webcam['media_url'] ) ) {
				continue;
			}

			if ( ! empty( $webcam['is_default'] ) ) {
				$defaults++;
			}

			$webcams[] = $webcam;
		}

		if ( ! empty( $webcams ) && 0 === $defaults ) {
			$webcams[0]['is_default'] = 1;
		}

		if ( $defaults > 1 ) {
			$default_found = false;
			foreach ( $webcams as &$webcam ) {
				if ( ! empty( $webcam['is_default'] ) && ! $default_found ) {
					$webcam['is_default'] = 1;
					$default_found        = true;
				} else {
					$webcam['is_default'] = 0;
				}
			}
			unset( $webcam );
		}

		update_option( self::OPTION_KEY, $webcams );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'    => self::MENU_SLUG,
					'updated' => '1',
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	public static function render_admin_page() {
		$webcams = self::get_webcams();
		?>
		<div class="wrap don-pesca-admin">
			<h1>Don Pesca Webcams</h1>
			<p>Gestiona el catalogo de webcams para el shortcode <code>[don_pesca_webcam_viewer]</code>.</p>
			<?php if ( isset( $_GET['updated'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p>Webcams guardadas.</p></div>
			<?php endif; ?>

			<div class="don-pesca-admin-card">
				<p><strong>Tipos soportados:</strong> <code>hls</code>, <code>youtube</code>, <code>image</code> e <code>iframe</code>. Usa <code>iframe</code> solo cuando no exista stream o imagen directa.</p>
			</div>

			<form method="post" action="">
				<?php wp_nonce_field( 'don_pesca_save_webcams' ); ?>
				<input type="hidden" name="don_pesca_webcams_action" value="save_webcams" />

				<div class="don-pesca-admin-toolbar">
					<button type="button" class="button button-secondary don-pesca-add-row">Anadir webcam</button>
					<button type="submit" class="button button-primary">Guardar cambios</button>
				</div>

				<div class="don-pesca-admin-list" data-next-index="<?php echo esc_attr( count( $webcams ) ); ?>">
					<?php foreach ( $webcams as $index => $webcam ) : ?>
						<?php self::render_admin_row( $webcam, $index ); ?>
					<?php endforeach; ?>
				</div>

				<script type="text/html" id="tmpl-don-pesca-webcam-row">
					<?php
					self::render_admin_row(
						array(
							'id'           => '',
							'label'        => '',
							'territory'    => '',
							'municipality' => '',
							'type'         => '',
							'player_type'  => 'hls',
							'media_url'    => '',
							'poster_url'   => '',
							'source_url'   => '',
							'notes'        => '',
							'is_default'   => 0,
							'is_enabled'   => 1,
						),
						'{{INDEX}}'
					);
					?>
				</script>
			</form>
		</div>
		<?php
	}

	private static function render_admin_row( $webcam, $index ) {
		?>
		<div class="don-pesca-admin-row">
			<div class="don-pesca-admin-row-header">
				<h2><?php echo esc_html( ! empty( $webcam['label'] ) ? (string) $webcam['label'] : 'Nueva webcam' ); ?></h2>
				<button type="button" class="button-link-delete don-pesca-remove-row">Eliminar</button>
			</div>
			<div class="don-pesca-admin-grid">
				<label>
					<span>Titulo</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][label]" value="<?php echo esc_attr( (string) $webcam['label'] ); ?>" />
				</label>
				<label>
					<span>ID</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][id]" value="<?php echo esc_attr( (string) $webcam['id'] ); ?>" placeholder="donostia-concha" />
				</label>
				<label>
					<span>Territorio</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][territory]" value="<?php echo esc_attr( (string) $webcam['territory'] ); ?>" />
				</label>
				<label>
					<span>Municipio</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][municipality]" value="<?php echo esc_attr( (string) $webcam['municipality'] ); ?>" />
				</label>
				<label>
					<span>Tipo</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][type]" value="<?php echo esc_attr( (string) $webcam['type'] ); ?>" />
				</label>
				<label>
					<span>Reproductor</span>
					<select name="webcams[<?php echo esc_attr( $index ); ?>][player_type]">
						<?php foreach ( self::get_player_types() as $player_type ) : ?>
							<option value="<?php echo esc_attr( $player_type ); ?>" <?php selected( $player_type, $webcam['player_type'] ); ?>><?php echo esc_html( $player_type ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="don-pesca-admin-grid-full">
					<span>URL o ID del medio</span>
					<input type="text" name="webcams[<?php echo esc_attr( $index ); ?>][media_url]" value="<?php echo esc_attr( (string) $webcam['media_url'] ); ?>" />
					<p class="description">En <code>youtube</code> usa solo el ID. En <code>hls</code>, la URL del <code>.m3u8</code>.</p>
				</label>
				<label class="don-pesca-admin-grid-full">
					<span>Poster / imagen previa</span>
					<input type="url" name="webcams[<?php echo esc_attr( $index ); ?>][poster_url]" value="<?php echo esc_attr( (string) $webcam['poster_url'] ); ?>" />
				</label>
				<label class="don-pesca-admin-grid-full">
					<span>URL de origen</span>
					<input type="url" name="webcams[<?php echo esc_attr( $index ); ?>][source_url]" value="<?php echo esc_attr( (string) $webcam['source_url'] ); ?>" />
				</label>
				<label class="don-pesca-admin-grid-full">
					<span>Notas</span>
					<textarea name="webcams[<?php echo esc_attr( $index ); ?>][notes]" rows="3"><?php echo esc_textarea( (string) $webcam['notes'] ); ?></textarea>
				</label>
				<label class="don-pesca-checkbox">
					<input type="checkbox" name="webcams[<?php echo esc_attr( $index ); ?>][is_default]" value="1" <?php checked( ! empty( $webcam['is_default'] ) ); ?> />
					<span>Predeterminada</span>
				</label>
				<label class="don-pesca-checkbox">
					<input type="checkbox" name="webcams[<?php echo esc_attr( $index ); ?>][is_enabled]" value="1" <?php checked( ! empty( $webcam['is_enabled'] ) ); ?> />
					<span>Activa en el frontend</span>
				</label>
			</div>
		</div>
		<?php
	}

	public static function render_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'default'          => '',
				'height'           => '560',
				'show_source_link' => 'yes',
			),
			$atts,
			'don_pesca_webcam_viewer'
		);

		$webcams = array_values(
			array_filter(
				self::get_webcams(),
				static function ( $webcam ) {
					return ! empty( $webcam['is_enabled'] );
				}
			)
		);

		if ( empty( $webcams ) ) {
			return '<p>No hay webcams activas disponibles.</p>';
		}

		$selected  = self::get_selected_webcam( $webcams, $atts['default'] );
		$viewer_id = 'don-pesca-viewer-' . wp_rand( 1000, 9999 );

		wp_enqueue_style( 'don-pesca-webcams' );
		wp_enqueue_script( 'don-pesca-webcams' );

		ob_start();
		?>
		<div class="don-pesca-viewer" id="<?php echo esc_attr( $viewer_id ); ?>" data-height="<?php echo esc_attr( absint( $atts['height'] ) ); ?>">
			<div class="don-pesca-viewer-controls">
				<label for="<?php echo esc_attr( $viewer_id ); ?>-select">Selecciona una webcam</label>
				<select id="<?php echo esc_attr( $viewer_id ); ?>-select" class="don-pesca-viewer-select">
					<?php foreach ( $webcams as $webcam ) : ?>
						<option
							value="<?php echo esc_attr( (string) $webcam['id'] ); ?>"
							data-player-type="<?php echo esc_attr( (string) $webcam['player_type'] ); ?>"
							data-media-url="<?php echo esc_attr( (string) $webcam['media_url'] ); ?>"
							data-poster-url="<?php echo esc_url( (string) $webcam['poster_url'] ); ?>"
							data-source-url="<?php echo esc_url( (string) $webcam['source_url'] ); ?>"
							data-label="<?php echo esc_attr( (string) $webcam['label'] ); ?>"
							data-meta="<?php echo esc_attr( self::build_meta_text( $webcam ) ); ?>"
							<?php selected( $selected['id'], $webcam['id'] ); ?>
						>
							<?php echo esc_html( (string) $webcam['label'] ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="don-pesca-viewer-stage" style="--don-pesca-height: <?php echo esc_attr( absint( $atts['height'] ) ); ?>px;">
				<div class="don-pesca-viewer-canvas"></div>
			</div>

			<div class="don-pesca-viewer-meta">
				<p class="don-pesca-viewer-title"><?php echo esc_html( (string) $selected['label'] ); ?></p>
				<p class="don-pesca-viewer-subtitle"><?php echo esc_html( self::build_meta_text( $selected ) ); ?></p>
				<?php if ( 'yes' === $atts['show_source_link'] ) : ?>
					<p class="don-pesca-viewer-link"><a href="<?php echo esc_url( (string) $selected['source_url'] ); ?>" target="_blank" rel="noopener noreferrer">Abrir fuente original</a></p>
				<?php endif; ?>
			</div>
		</div>
		<?php

		return (string) ob_get_clean();
	}

	private static function build_meta_text( $webcam ) {
		return trim(
			implode(
				' | ',
				array_filter(
					array(
						isset( $webcam['territory'] ) ? $webcam['territory'] : '',
						isset( $webcam['municipality'] ) ? $webcam['municipality'] : '',
						isset( $webcam['type'] ) ? $webcam['type'] : '',
					)
				)
			)
		);
	}

	private static function get_selected_webcam( $webcams, $preferred ) {
		if ( ! empty( $preferred ) ) {
			foreach ( $webcams as $webcam ) {
				if ( $preferred === $webcam['id'] ) {
					return $webcam;
				}
			}
		}

		foreach ( $webcams as $webcam ) {
			if ( ! empty( $webcam['is_default'] ) ) {
				return $webcam;
			}
		}

		return $webcams[0];
	}
}

Don_Pesca_Webcams_Plugin::init();
