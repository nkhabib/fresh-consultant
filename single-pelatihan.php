<?php
/**
 * Single Pelatihan Detail Template (Design 1.2)
 *
 * @package Fresh_Consultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id      = get_the_ID();
	$meta         = fc_get_pelatihan_meta( $post_id );
	$title        = get_the_title();
	$reg_page     = get_page_by_path( 'pendaftaran-pelatihan' );
	$reg_page_url = $reg_page ? add_query_arg( 'pelatihan', rawurlencode( $title ), get_permalink( $reg_page ) ) : home_url( '/pendaftaran-pelatihan/?pelatihan=' . rawurlencode( $title ) );

	$check_icon = '<svg class="fc-check-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path></svg>';

	$modul_groups = array(
		array(
			'title' => 'Kelompok Dasar',
			'items' => array(
				'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			),
		),
		array(
			'title' => 'Kelompok Inti',
			'items' => array(
				'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
				'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
				'Prinsip Penerapan Faktor Jatuh (1JP)',
				'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
				'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)',
				'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
			),
		),
		array(
			'title' => 'Kelompok Penunjang',
			'items' => array(
				'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
			),
		),
	);

	$persyaratan_items = array(
		'Berpendidikan sekurang-kurangnya berpendidikan SD',
		'Berbadan sehat',
		'Berkelakuan baik',
		'Bekerja penuh di instansi yang bersangkutan',
	);

	$fasilitas_items = array(
		'Training Kit',
		'Handout',
		'Sertifikat',
		'1x Makan Siang & 2x Coffee Break',
		'Souvenir',
	);

	$method_items = array(
		'Pre Test',
		'Presentation',
		'Discussion',
		'Case Study',
		'Post Test',
		'Evaluation',
	);
	?>

	<!-- Detail Hero (Design 1.2) -->
	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero-grid">
			<div class="fc-detail-hero-info" data-aos="fade-up">
				<h1 class="fc-detail-title"><?php echo esc_html( $title ); ?></h1>
				<div class="fc-cert-pill">
					<?php echo $check_icon; ?>
					<span><?php echo esc_html( $meta['sertifikat_info'] ); ?></span>
				</div>
				<div class="fc-detail-hero-cta">
					<a href="#fc-quick-register" class="fc-btn fc-btn-primary fc-btn-pill fc-smooth-scroll">
						Daftar Pelatihan Sekarang
					</a>
				</div>
			</div>
			<div class="fc-detail-hero-media" data-aos="fade-up">
				<img src="<?php echo esc_url( $meta['thumb_url'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
			</div>
		</div>
	</section>

	<!-- Metadata Strip -->
	<section class="fc-detail-meta-strip">
		<div class="fc-container fc-meta-strip-grid">
			<div class="fc-meta-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
				<span><?php echo esc_html( $meta['tanggal'] ); ?></span>
			</div>
			<div class="fc-meta-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
				<span><?php echo esc_html( $meta['metode'] ); ?></span>
			</div>
			<div class="fc-meta-item">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
				<span><?php echo esc_html( $meta['kota'] ); ?></span>
			</div>
		</div>
	</section>

	<!-- Anchor Tabs -->
	<nav class="fc-detail-tabs-bar" id="fc-detail-tabs" aria-label="Navigasi Bagian Pelatihan">
		<div class="fc-container">
			<ul class="fc-tabs-list">
				<li><a href="#overview" class="fc-tab-link is-active">Overview</a></li>
				<li><a href="#kurikulum" class="fc-tab-link">Kurikulum</a></li>
				<li><a href="#persyaratan" class="fc-tab-link">Persyaratan</a></li>
				<li><a href="#fasilitas" class="fc-tab-link">Fasilitas</a></li>
				<li><a href="#training-method" class="fc-tab-link">Training Method</a></li>
				<li><a href="#jadwal" class="fc-tab-link">Jadwal</a></li>
			</ul>
		</div>
	</nav>

	<!-- Main Two-Column Content -->
	<section class="fc-detail-main">
		<div class="fc-container fc-detail-layout">
			<!-- Left Column -->
			<div class="fc-detail-content-col">
				<div id="overview" class="fc-detail-block">
					<h2 class="fc-detail-heading">Tentang Pelatihan</h2>
					<div class="fc-prose">
						<?php the_content(); ?>
					</div>
				</div>

				<div id="kurikulum" class="fc-detail-block">
					<h2 class="fc-detail-heading">Modul yang Dipelajari</h2>
					<div class="fc-accordion-stack">
						<?php foreach ( $modul_groups as $group ) : ?>
							<div class="fc-accordion-card is-open">
								<button type="button" class="fc-accordion-trigger" aria-expanded="true">
									<span><?php echo esc_html( $group['title'] ); ?></span>
									<svg class="fc-accordion-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"></polyline></svg>
								</button>
								<div class="fc-accordion-body">
									<ul class="fc-checklist">
										<?php foreach ( $group['items'] as $item ) : ?>
											<li>
												<?php echo $check_icon; ?>
												<span><?php echo esc_html( $item ); ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div id="persyaratan" class="fc-detail-block">
					<h2 class="fc-detail-heading">Persyaratan Peserta</h2>
					<div class="fc-list-card">
						<ul class="fc-checklist">
							<?php foreach ( $persyaratan_items as $item ) : ?>
								<li>
									<?php echo $check_icon; ?>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>

				<div id="fasilitas" class="fc-detail-block">
					<h2 class="fc-detail-heading">Fasilitas</h2>
					<div class="fc-list-card">
						<ul class="fc-checklist">
							<?php foreach ( $fasilitas_items as $item ) : ?>
								<li>
									<?php echo $check_icon; ?>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>

				<div id="training-method" class="fc-detail-block">
					<h2 class="fc-detail-heading">Training Method</h2>
					<div class="fc-list-card">
						<ul class="fc-checklist">
							<?php foreach ( $method_items as $item ) : ?>
								<li>
									<?php echo $check_icon; ?>
									<span><?php echo esc_html( $item ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>

				<div id="jadwal" class="fc-detail-block">
					<h2 class="fc-detail-heading">Jadwal Pelatihan Tersedia</h2>
					<div class="fc-table-wrap">
						<table class="fc-schedule-table">
							<thead>
								<tr>
									<th>Tanggal</th>
									<th>Tempat</th>
									<th>Kota</th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<td><strong><?php echo esc_html( $meta['tanggal'] ); ?></strong></td>
									<td><?php echo esc_html( $meta['tempat'] ); ?></td>
									<td><?php echo esc_html( $meta['kota'] ); ?></td>
								</tr>
							</tbody>
						</table>
					</div>
				</div>
			</div>

			<!-- Right Column: Sticky Quick Registration Card -->
			<aside class="fc-detail-sidebar" id="fc-quick-register">
				<div class="fc-sticky-form-card">
					<form id="fc-quick-register-form" class="fc-form" novalidate>
						<input type="hidden" name="form_type" value="quick" />

						<div class="fc-form-group">
							<label for="qr_nama_lengkap">Nama Lengkap <span class="fc-req">*</span></label>
							<input type="text" id="qr_nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-group">
							<label for="qr_nama_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
							<input type="text" id="qr_nama_perusahaan" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-group">
							<label for="qr_email">Email <span class="fc-req">*</span></label>
							<input type="email" id="qr_email" name="email" placeholder="Masukkan email Anda" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-group">
							<label for="qr_no_hp">No Hp <span class="fc-req">*</span></label>
							<input type="tel" id="qr_no_hp" name="no_hp" placeholder="Masukkan nomor HP Anda" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-group">
							<label for="qr_judul_pelatihan">Judul Pelatihan <span class="fc-req">*</span></label>
							<input type="text" id="qr_judul_pelatihan" name="judul_pelatihan" value="<?php echo esc_attr( $title ); ?>" placeholder="Masukkan judul pelatihan" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-group">
							<label for="qr_pesan">Pesan <span class="fc-req">*</span></label>
							<input type="text" id="qr_pesan" name="pesan" placeholder="Tulis pesan Anda" required />
							<span class="fc-field-error"></span>
						</div>

						<div class="fc-form-alert" id="fc-quick-form-alert" hidden></div>

						<button type="submit" class="fc-btn fc-btn-primary fc-btn-pill fc-btn-block" id="fc-quick-submit-btn">
							<span class="fc-btn-text">Daftar Pelatihan Sekarang</span>
							<span class="fc-btn-spinner" hidden></span>
						</button>

						<p class="fc-form-alt-link">
							Pendaftaran kolektif / perusahaan? <a href="<?php echo esc_url( $reg_page_url ); ?>">Isi Form Bertahap &rarr;</a>
						</p>
					</form>
				</div>
			</aside>
		</div>
	</section>

	<!-- Related Trainings -->
	<?php
	$related_query = new WP_Query(
		array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
		)
	);
	if ( $related_query->have_posts() ) :
		?>
		<section class="fc-related-section">
			<div class="fc-container">
				<h2 class="fc-section-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
				<div class="fc-cards-grid fc-cards-grid-3">
					<?php
					while ( $related_query->have_posts() ) :
						$related_query->the_post();
						echo fc_render_pelatihan_card( get_the_ID() );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php endwhile; ?>

<?php
get_footer();
