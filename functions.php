<?php
/**
 * Fresh Consultant Theme Functions
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * 1. Theme Setup
 */
function fc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama (Header)', 'fresh-consultant' ),
			'footer'  => __( 'Menu Navigasi (Footer)', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * 2. Enqueue Styles & Scripts
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fresh-consultant-style',
		get_stylesheet_uri(),
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fresh-consultant-main',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fresh-consultant-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fresh-consultant-main',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);

	$reg_page     = get_page_by_path( 'pendaftaran-pelatihan' );
	$reg_page_url = $reg_page ? get_permalink( $reg_page ) : home_url( '/pendaftaran-pelatihan/' );

	wp_localize_script(
		'fresh-consultant-main',
		'fcData',
		array(
			'ajaxUrl'             => admin_url( 'admin-ajax.php' ),
			'nonce'               => wp_create_nonce( 'fc_ajax_nonce' ),
			'registrationPageUrl' => esc_url( $reg_page_url ),
			'homeUrl'             => esc_url( home_url( '/' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * 3. Register Custom Post Types & Taxonomies
 */
function fc_register_post_types_and_taxonomies() {
	// CPT: Pelatihan
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => __( 'Program Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Program Pelatihan', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Pelatihan tidak ditemukan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest' => true,
		)
	);

	// Taxonomies for Pelatihan
	$taxonomies = array(
		'sertifikasi_pelatihan' => array(
			'label' => __( 'Tipe Sertifikasi', 'fresh-consultant' ),
			'slug'  => 'sertifikasi',
		),
		'kategori_pelatihan'    => array(
			'label' => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'slug'  => 'kategori-pelatihan',
		),
		'metode_pelatihan'      => array(
			'label' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'slug'  => 'metode-pelatihan',
		),
		'lokasi_pelatihan'      => array(
			'label' => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'slug'  => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $tax_key => $tax_info ) {
		register_taxonomy(
			$tax_key,
			'pelatihan',
			array(
				'label'        => $tax_info['label'],
				'hierarchical' => true,
				'public'       => true,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => $tax_info['slug'] ),
			)
		);
	}

	// CPT: Pendaftaran Pelatihan (leads / form submissions)
	register_post_type(
		'pendaftaran_pelatihan',
		array(
			'labels'       => array(
				'name'          => __( 'Pendaftaran Masuk', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'custom-fields' ),
			'capabilities' => array(
				'create_posts' => 'do_not_allow',
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'fc_register_post_types_and_taxonomies' );

/**
 * 4. Helper: Get Pelatihan Metadata with Sensible Defaults
 */
function fc_get_pelatihan_meta( $post_id ) {
	$tanggal  = get_post_meta( $post_id, '_fc_tanggal', true ) ?: '12 September 2026';
	$tempat   = get_post_meta( $post_id, '_fc_tempat', true ) ?: '-';
	$kota     = get_post_meta( $post_id, '_fc_kota', true );
	$badge    = get_post_meta( $post_id, '_fc_sertifikat_badge', true ) ?: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
	$metode   = wp_get_post_terms( $post_id, 'metode_pelatihan', array( 'fields' => 'names' ) );
	$kategori = wp_get_post_terms( $post_id, 'kategori_pelatihan', array( 'fields' => 'names' ) );
	$lokasi   = wp_get_post_terms( $post_id, 'lokasi_pelatihan', array( 'fields' => 'names' ) );

	$metode_name   = ! empty( $metode ) && ! is_wp_error( $metode ) ? $metode[0] : 'Online';
	$kategori_name = ! empty( $kategori ) && ! is_wp_error( $kategori ) ? $kategori[0] : 'K3 & Safety';
	$lokasi_name   = ! empty( $lokasi ) && ! is_wp_error( $lokasi ) ? $lokasi[0] : ( $kota ?: 'Yogyakarta' );

	$thumb_url = get_the_post_thumbnail_url( $post_id, 'medium_large' );
	if ( ! $thumb_url ) {
		$thumb_url = FC_THEME_URI . '/assets/images/training-card.jpg';
	}

	return array(
		'tanggal'         => $tanggal,
		'tempat'          => $tempat,
		'kota'            => $kota ?: $lokasi_name,
		'sertifikat_info' => $badge,
		'metode'          => $metode_name,
		'kategori'        => $kategori_name,
		'lokasi'          => $lokasi_name,
		'thumb_url'       => $thumb_url,
	);
}

/**
 * 5. Meta Box for Pelatihan Details in WP Admin
 */
function fc_add_pelatihan_metaboxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail Jadwal & Sertifikasi Pelatihan', 'fresh-consultant' ),
		'fc_render_pelatihan_metabox',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_metaboxes' );

function fc_render_pelatihan_metabox( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );
	$tanggal = get_post_meta( $post->ID, '_fc_tanggal', true );
	$tempat  = get_post_meta( $post->ID, '_fc_tempat', true );
	$kota    = get_post_meta( $post->ID, '_fc_kota', true );
	$badge   = get_post_meta( $post->ID, '_fc_sertifikat_badge', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="fc_tanggal">Tanggal Pelatihan</label></th>
			<td><input type="text" id="fc_tanggal" name="fc_tanggal" value="<?php echo esc_attr( $tanggal ); ?>" class="regular-text" placeholder="Contoh: 2 - 4 September 2026" /></td>
		</tr>
		<tr>
			<th><label for="fc_tempat">Tempat / Venue</label></th>
			<td><input type="text" id="fc_tempat" name="fc_tempat" value="<?php echo esc_attr( $tempat ); ?>" class="regular-text" placeholder="Contoh: Hotel Tentrem / -" /></td>
		</tr>
		<tr>
			<th><label for="fc_kota">Kota</label></th>
			<td><input type="text" id="fc_kota" name="fc_kota" value="<?php echo esc_attr( $kota ); ?>" class="regular-text" placeholder="Contoh: Yogyakarta" /></td>
		</tr>
		<tr>
			<th><label for="fc_sertifikat_badge">Info Sertifikat (Banner)</label></th>
			<td><input type="text" id="fc_sertifikat_badge" name="fc_sertifikat_badge" value="<?php echo esc_attr( $badge ); ?>" class="large-text" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)" /></td>
		</tr>
	</table>
	<?php
}

function fc_save_pelatihan_meta( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array(
		'fc_tanggal'          => '_fc_tanggal',
		'fc_tempat'           => '_fc_tempat',
		'fc_kota'             => '_fc_kota',
		'fc_sertifikat_badge' => '_fc_sertifikat_badge',
	);

	foreach ( $fields as $input_key => $meta_key ) {
		if ( isset( $_POST[ $input_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $input_key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan_meta' );

/**
 * 6. Render Single Pelatihan Card (Reusable Template Helper)
 */
function fc_render_pelatihan_card( $post_id ) {
	$meta  = fc_get_pelatihan_meta( $post_id );
	$title = get_the_title( $post_id );
	$link  = get_permalink( $post_id );
	$badge_label = ( stripos( $meta['metode'], 'online' ) !== false ) ? 'Online' : 'Offline';
	ob_start();
	?>
	<article class="fc-card" data-aos="fade-up">
		<a href="<?php echo esc_url( $link ); ?>" class="fc-card-link">
			<div class="fc-card-thumb">
				<span class="fc-card-badge <?php echo 'Online' === $badge_label ? 'is-online' : 'is-offline'; ?>">
					<?php echo esc_html( $badge_label ); ?>
				</span>
				<img src="<?php echo esc_url( $meta['thumb_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" />
			</div>
			<div class="fc-card-body">
				<h3 class="fc-card-title"><?php echo esc_html( $title ); ?></h3>
				<p class="fc-card-meta-sub">
					<?php echo esc_html( $meta['kategori'] ); ?> <span>|</span> <?php echo esc_html( $meta['lokasi'] ); ?>
				</p>
				<p class="fc-card-date">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
					<span><?php echo esc_html( $meta['tanggal'] ); ?></span>
				</p>
			</div>
		</a>
	</article>
	<?php
	return ob_get_clean();
}

/**
 * 7. Render Pagination Helper
 */
function fc_render_pagination( $current_page, $total_pages, $section_type ) {
	if ( $total_pages <= 1 ) {
		return '';
	}
	ob_start();
	?>
	<nav class="fc-pagination" aria-label="Navigasi Halaman" data-section="<?php echo esc_attr( $section_type ); ?>">
		<button type="button" class="fc-page-btn fc-page-nav" data-page="<?php echo esc_attr( max( 1, $current_page - 1 ) ); ?>" <?php disabled( $current_page <= 1 ); ?> aria-label="Sebelumnya">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
		</button>
		<?php for ( $i = 1; $i <= $total_pages; $i++ ) : ?>
			<button type="button" class="fc-page-btn <?php echo ( $i === (int) $current_page ) ? 'is-active' : ''; ?>" data-page="<?php echo esc_attr( $i ); ?>">
				<?php echo esc_html( $i ); ?>
			</button>
		<?php endfor; ?>
		<button type="button" class="fc-page-btn fc-page-nav" data-page="<?php echo esc_attr( min( $total_pages, $current_page + 1 ) ); ?>" <?php disabled( $current_page >= $total_pages ); ?> aria-label="Selanjutnya">
			<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
		</button>
	</nav>
	<?php
	return ob_get_clean();
}

/**
 * 8. Query Helper for Catalog Sections
 */
function fc_query_pelatihan_section( $sertifikasi_slug, $args = array() ) {
	$paged    = isset( $args['paged'] ) ? max( 1, (int) $args['paged'] ) : 1;
	$per_page = isset( $args['per_page'] ) ? (int) $args['per_page'] : 12;
	$search   = isset( $args['q'] ) ? sanitize_text_field( $args['q'] ) : '';
	$kategori = isset( $args['kategori'] ) ? sanitize_text_field( $args['kategori'] ) : '';
	$metode   = isset( $args['metode'] ) ? sanitize_text_field( $args['metode'] ) : '';
	$lokasi   = isset( $args['lokasi'] ) ? sanitize_text_field( $args['lokasi'] ) : '';
	$urutkan  = isset( $args['urutkan'] ) ? sanitize_text_field( $args['urutkan'] ) : 'terbaru';

	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'sertifikasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $sertifikasi_slug,
		),
	);

	if ( ! empty( $kategori ) ) {
		$tax_query[] = array(
			'taxonomy' => 'kategori_pelatihan',
			'field'    => 'slug',
			'terms'    => $kategori,
		);
	}
	if ( ! empty( $metode ) ) {
		$tax_query[] = array(
			'taxonomy' => 'metode_pelatihan',
			'field'    => 'slug',
			'terms'    => $metode,
		);
	}
	if ( ! empty( $lokasi ) ) {
		$tax_query[] = array(
			'taxonomy' => 'lokasi_pelatihan',
			'field'    => 'slug',
			'terms'    => $lokasi,
		);
	}

	$orderby = 'date';
	$order   = 'DESC';
	if ( 'az' === $urutkan ) {
		$orderby = 'title';
		$order   = 'ASC';
	} elseif ( 'za' === $urutkan ) {
		$orderby = 'title';
		$order   = 'DESC';
	} elseif ( 'terlama' === $urutkan ) {
		$orderby = 'date';
		$order   = 'ASC';
	}

	$query_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => $paged,
		'tax_query'      => $tax_query,
		'orderby'        => $orderby,
		'order'          => $order,
	);

	if ( ! empty( $search ) ) {
		$query_args['s'] = $search;
	}

	return new WP_Query( $query_args );
}

/**
 * 9. AJAX Handler: Live Filter, Search & Pagination
 */
function fc_ajax_filter_pelatihan() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$sertifikasi_filter = isset( $_POST['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_POST['sertifikasi'] ) ) : '';
	$target_section     = isset( $_POST['target_section'] ) ? sanitize_text_field( wp_unslash( $_POST['target_section'] ) ) : 'all';

	$base_args = array(
		'q'        => isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '',
		'kategori' => isset( $_POST['kategori'] ) ? sanitize_text_field( wp_unslash( $_POST['kategori'] ) ) : '',
		'metode'   => isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '',
		'lokasi'   => isset( $_POST['lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['lokasi'] ) ) : '',
		'urutkan'  => isset( $_POST['urutkan'] ) ? sanitize_text_field( wp_unslash( $_POST['urutkan'] ) ) : 'terbaru',
		'per_page' => 12,
	);

	$response = array();

	$sections_to_query = array();
	if ( 'sertifikasi' === $target_section || 'all' === $target_section ) {
		if ( empty( $sertifikasi_filter ) || 'sertifikasi' === $sertifikasi_filter ) {
			$sections_to_query['sertifikasi'] = isset( $_POST['paged_sertifikasi'] ) ? (int) $_POST['paged_sertifikasi'] : 1;
		} else {
			$response['sertifikasi'] = array(
				'hidden' => true,
				'cards'  => '',
				'pages'  => '',
				'found'  => 0,
			);
		}
	}

	if ( 'non-sertifikasi' === $target_section || 'all' === $target_section ) {
		if ( empty( $sertifikasi_filter ) || 'non-sertifikasi' === $sertifikasi_filter ) {
			$sections_to_query['non-sertifikasi'] = isset( $_POST['paged_non_sertifikasi'] ) ? (int) $_POST['paged_non_sertifikasi'] : 1;
		} else {
			$response['non-sertifikasi'] = array(
				'hidden' => true,
				'cards'  => '',
				'pages'  => '',
				'found'  => 0,
			);
		}
	}

	foreach ( $sections_to_query as $slug => $paged ) {
		$args          = $base_args;
		$args['paged'] = $paged;
		$query         = fc_query_pelatihan_section( $slug, $args );

		$cards_html = '';
		if ( $query->have_posts() ) {
			while ( $query->have_posts() ) {
				$query->the_post();
				$cards_html .= fc_render_pelatihan_card( get_the_ID() );
			}
			wp_reset_postdata();
		} else {
			$cards_html = '<div class="fc-empty-state"><p>Tidak ada program pelatihan yang sesuai dengan filter Anda.</p></div>';
		}

		$response[ $slug ] = array(
			'hidden' => false,
			'cards'  => $cards_html,
			'pages'  => fc_render_pagination( $paged, $query->max_num_pages, $slug ),
			'found'  => (int) $query->found_posts,
		);
	}

	wp_send_json_success( $response );
}
add_action( 'wp_ajax_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );
add_action( 'wp_ajax_nopriv_fc_filter_pelatihan', 'fc_ajax_filter_pelatihan' );

/**
 * 10. AJAX Handler: Submit Training Registration (Quick & Multi-Step)
 */
function fc_ajax_submit_registration() {
	check_ajax_referer( 'fc_ajax_nonce', 'nonce' );

	$form_type       = isset( $_POST['form_type'] ) ? sanitize_text_field( wp_unslash( $_POST['form_type'] ) ) : 'quick';
	$nama_lengkap    = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
	$nama_perusahaan = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
	$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$no_hp           = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
	$judul_pelatihan = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$jumlah_peserta  = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '';
	$jabatan         = isset( $_POST['jabatan'] ) ? sanitize_text_field( wp_unslash( $_POST['jabatan'] ) ) : '';
	$metode          = isset( $_POST['metode'] ) ? sanitize_text_field( wp_unslash( $_POST['metode'] ) ) : '';
	$tanggal_rencana = isset( $_POST['tanggal_rencana'] ) ? sanitize_text_field( wp_unslash( $_POST['tanggal_rencana'] ) ) : '';
	$kota            = isset( $_POST['kota'] ) ? sanitize_text_field( wp_unslash( $_POST['kota'] ) ) : '';
	$pesan           = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';

	$errors = array();

	if ( empty( $nama_perusahaan ) ) {
		$errors['nama_perusahaan'] = 'Nama perusahaan wajib diisi.';
	}
	if ( empty( $nama_lengkap ) ) {
		$errors['nama_lengkap'] = 'Nama lengkap wajib diisi.';
	}
	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = 'Format email tidak valid.';
	}
	if ( empty( $no_hp ) || strlen( preg_replace( '/\D/', '', $no_hp ) ) < 9 ) {
		$errors['no_hp'] = 'Nomor HP/WhatsApp minimal 9 digit.';
	}
	if ( 'quick' === $form_type && empty( $judul_pelatihan ) ) {
		$errors['judul_pelatihan'] = 'Judul pelatihan wajib diisi.';
	}
	if ( 'quick' === $form_type && empty( $pesan ) ) {
		$errors['pesan'] = 'Pesan wajib diisi.';
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error(
			array(
				'message' => 'Mohon periksa kembali data yang Anda masukkan.',
				'errors'  => $errors,
			),
			422
		);
	}

	$post_title = sprintf(
		'[%s] %s - %s',
		strtoupper( $form_type ),
		$nama_perusahaan,
		$judul_pelatihan ? $judul_pelatihan : 'Permintaan Pelatihan'
	);

	$registration_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran_pelatihan',
			'post_status' => 'publish',
			'post_title'  => $post_title,
		),
		true
	);

	if ( is_wp_error( $registration_id ) ) {
		wp_send_json_error(
			array(
				'message' => 'Terjadi kesalahan saat menyimpan pendaftaran. Silakan coba lagi.',
			),
			500
		);
	}

	$meta_fields = array(
		'_fc_reg_type'            => $form_type,
		'_fc_reg_nama_lengkap'    => $nama_lengkap,
		'_fc_reg_nama_perusahaan' => $nama_perusahaan,
		'_fc_reg_email'           => $email,
		'_fc_reg_no_hp'           => $no_hp,
		'_fc_reg_judul_pelatihan' => $judul_pelatihan,
		'_fc_reg_jumlah_peserta'  => $jumlah_peserta,
		'_fc_reg_jabatan'         => $jabatan,
		'_fc_reg_metode'          => $metode,
		'_fc_reg_tanggal'         => $tanggal_rencana,
		'_fc_reg_kota'            => $kota,
		'_fc_reg_pesan'           => $pesan,
	);

	foreach ( $meta_fields as $k => $v ) {
		if ( '' !== $v ) {
			update_post_meta( $registration_id, $k, $v );
		}
	}

	$ref_code = 'FC-' . date( 'Ymd' ) . '-' . str_pad( (string) $registration_id, 4, '0', STR_PAD_LEFT );
	update_post_meta( $registration_id, '_fc_reg_ref_code', $ref_code );

	// Send email notification to site admin (non-blocking if mail server not configured)
	$admin_email = get_option( 'admin_email' );
	if ( $admin_email ) {
		$subject = sprintf( '[Fresh Consultant] Pendaftaran Baru %s', $ref_code );
		$body    = "Kode Referensi: {$ref_code}\nNama PIC: {$nama_lengkap}\nPerusahaan: {$nama_perusahaan}\nEmail: {$email}\nNo HP: {$no_hp}\nPelatihan: {$judul_pelatihan}\nJumlah Peserta: {$jumlah_peserta}\nPesan: {$pesan}";
		@wp_mail( $admin_email, $subject, $body );
	}

	wp_send_json_success(
		array(
			'message'  => 'Pendaftaran berhasil dikirim! Tim kami akan segera menghubungi Anda.',
			'ref_code' => $ref_code,
		)
	);
}
add_action( 'wp_ajax_fc_submit_registration', 'fc_ajax_submit_registration' );
add_action( 'wp_ajax_nopriv_fc_submit_registration', 'fc_ajax_submit_registration' );

/**
 * 11. Auto-Seeder: Populate Demo Data on Theme Activation
 */
function fc_seed_initial_data() {
	if ( get_option( 'fc_demo_seeded_v1' ) ) {
		return;
	}

	// Ensure terms exist
	$sertifikasi_terms = array(
		'Sertifikasi'     => 'sertifikasi',
		'Non Sertifikasi' => 'non-sertifikasi',
	);
	foreach ( $sertifikasi_terms as $name => $slug ) {
		if ( ! term_exists( $slug, 'sertifikasi_pelatihan' ) ) {
			wp_insert_term( $name, 'sertifikasi_pelatihan', array( 'slug' => $slug ) );
		}
	}

	$kategori_list = array( 'K3 & Safety', 'Lingkungan', 'Manajemen Mutu' );
	foreach ( $kategori_list as $kat ) {
		if ( ! term_exists( $kat, 'kategori_pelatihan' ) ) {
			wp_insert_term( $kat, 'kategori_pelatihan' );
		}
	}

	$metode_list = array( 'Online', 'Tatap Muka (Offline)', 'Hybrid' );
	foreach ( $metode_list as $met ) {
		if ( ! term_exists( $met, 'metode_pelatihan' ) ) {
			wp_insert_term( $met, 'metode_pelatihan' );
		}
	}

	$lokasi_list = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' );
	foreach ( $lokasi_list as $lok ) {
		if ( ! term_exists( $lok, 'lokasi_pelatihan' ) ) {
			wp_insert_term( $lok, 'lokasi_pelatihan' );
		}
	}

	// Sample Sertifikasi trainings (12 items to fill 3x4 grid like Design 1.1)
	$sertifikasi_items = array(
		array(
			'title'   => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'tanggal' => '2 - 4 September 2026',
			'metode'  => 'Tatap Muka (Offline)',
			'lokasi'  => 'Yogyakarta',
			'kat'     => 'K3 & Safety',
		),
		array( 'title' => 'Pelatihan Ahli K3 Umum', 'tanggal' => '12 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pembinaan Ahli K3 Konstruksi Muda', 'tanggal' => '14 September 2026', 'metode' => 'Online', 'lokasi' => 'Jakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Sertifikasi Petugas K3 Ruang Terbatas (Confined Space)', 'tanggal' => '16 September 2026', 'metode' => 'Tatap Muka (Offline)', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pelatihan Teknisi K3 Listrik KEMNAKER RI', 'tanggal' => '19 September 2026', 'metode' => 'Online', 'lokasi' => 'Surabaya', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pembinaan Petugas P3K di Tempat Kerja', 'tanggal' => '21 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Sertifikasi Operator Forklift Kelas II', 'tanggal' => '23 September 2026', 'metode' => 'Tatap Muka (Offline)', 'lokasi' => 'Bandung', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pelatihan Auditor SMK3 PP No. 50 Tahun 2012', 'tanggal' => '25 September 2026', 'metode' => 'Online', 'lokasi' => 'Jakarta', 'kat' => 'Manajemen Mutu' ),
		array( 'title' => 'Pembinaan Ahli K3 Kimia & B3', 'tanggal' => '28 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'Lingkungan' ),
		array( 'title' => 'Sertifikasi Petugas Peran Kebakaran Kelas D', 'tanggal' => '2 Oktober 2026', 'metode' => 'Tatap Muka (Offline)', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pelatihan Operator Boiler & Pesawat Uap', 'tanggal' => '5 Oktober 2026', 'metode' => 'Online', 'lokasi' => 'Surabaya', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pembinaan Ahli K3 Lingkungan Kerja', 'tanggal' => '8 Oktober 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'Lingkungan' ),
	);

	foreach ( $sertifikasi_items as $item ) {
		if ( ! get_page_by_title( $item['title'], OBJECT, 'pelatihan' ) ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.',
				)
			);
			if ( ! is_wp_error( $pid ) ) {
				wp_set_object_terms( $pid, 'sertifikasi', 'sertifikasi_pelatihan' );
				wp_set_object_terms( $pid, $item['kat'], 'kategori_pelatihan' );
				wp_set_object_terms( $pid, $item['metode'], 'metode_pelatihan' );
				wp_set_object_terms( $pid, $item['lokasi'], 'lokasi_pelatihan' );
				update_post_meta( $pid, '_fc_tanggal', $item['tanggal'] );
				update_post_meta( $pid, '_fc_tempat', '-' );
				update_post_meta( $pid, '_fc_kota', $item['lokasi'] );
			}
		}
	}

	// Sample Non Sertifikasi trainings (6 items)
	$non_sertifikasi_items = array(
		array( 'title' => 'Pelatihan Ahli K3 Umum (In-House)', 'tanggal' => '12 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Basic Safety Awareness & Hazard Identification', 'tanggal' => '15 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Workshop Penyusunan HIRADC & JSA', 'tanggal' => '18 September 2026', 'metode' => 'Online', 'lokasi' => 'Jakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Emergency Response & Fire Drill Training', 'tanggal' => '22 September 2026', 'metode' => 'Tatap Muka (Offline)', 'lokasi' => 'Yogyakarta', 'kat' => 'K3 & Safety' ),
		array( 'title' => 'Pelatihan Pengelolaan Limbah B3 Industri', 'tanggal' => '26 September 2026', 'metode' => 'Online', 'lokasi' => 'Surabaya', 'kat' => 'Lingkungan' ),
		array( 'title' => 'Internal Audit ISO 45001:2018 & ISO 9001:2015', 'tanggal' => '30 September 2026', 'metode' => 'Online', 'lokasi' => 'Yogyakarta', 'kat' => 'Manajemen Mutu' ),
	);

	foreach ( $non_sertifikasi_items as $item ) {
		if ( ! get_page_by_title( $item['title'], OBJECT, 'pelatihan' ) ) {
			$pid = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => 'Program pelatihan non-sertifikasi yang berfokus pada peningkatan kompetensi praktis tim keselamatan dan operasional di perusahaan Anda.',
				)
			);
			if ( ! is_wp_error( $pid ) ) {
				wp_set_object_terms( $pid, 'non-sertifikasi', 'sertifikasi_pelatihan' );
				wp_set_object_terms( $pid, $item['kat'], 'kategori_pelatihan' );
				wp_set_object_terms( $pid, $item['metode'], 'metode_pelatihan' );
				wp_set_object_terms( $pid, $item['lokasi'], 'lokasi_pelatihan' );
				update_post_meta( $pid, '_fc_tanggal', $item['tanggal'] );
				update_post_meta( $pid, '_fc_tempat', '-' );
				update_post_meta( $pid, '_fc_kota', $item['lokasi'] );
			}
		}
	}

	// Create Pendaftaran Pelatihan page if missing
	if ( ! get_page_by_path( 'pendaftaran-pelatihan' ) ) {
		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Pendaftaran Pelatihan',
				'post_name'    => 'pendaftaran-pelatihan',
				'post_content' => '',
			)
		);
		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', 'page-pendaftaran.php' );
		}
	}

	update_option( 'fc_demo_seeded_v1', 1 );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_seed_initial_data' );
add_action( 'init', 'fc_seed_initial_data', 20 );

/**
 * 12. Fallback Navigation Menu if User Hasn't Assigned One in WP Admin
 */
function fc_fallback_primary_menu() {
	$reg_page     = get_page_by_path( 'pendaftaran-pelatihan' );
	$reg_page_url = $reg_page ? get_permalink( $reg_page ) : home_url( '/pendaftaran-pelatihan/' );
	?>
	<ul class="fc-nav-list">
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#tentang' ) ); ?>">Tentang Kami</a></li>
		<li class="menu-item-has-children">
			<a href="<?php echo esc_url( home_url( '/#sertifikasi' ) ); ?>">
				Pelatihan
				<svg class="fc-chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
			</a>
			<ul class="sub-menu">
				<li><a href="<?php echo esc_url( home_url( '/#sertifikasi' ) ); ?>">Program Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( home_url( '/#non-sertifikasi' ) ); ?>">Program Non Sertifikasi</a></li>
				<li><a href="<?php echo esc_url( $reg_page_url ); ?>">Pendaftaran Pelatihan</a></li>
			</ul>
		</li>
		<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>">Artikel</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#aktivitas' ) ); ?>">Aktivitas</a></li>
		<li><a href="<?php echo esc_url( $reg_page_url ); ?>">Kontak</a></li>
	</ul>
	<?php
}
