<?php
/**
 * Template Part: Program Pelatihan Catalog (Design 1.1)
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$q_search    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$q_kategori  = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
$q_metode    = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
$q_sertif    = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$q_lokasi    = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
$q_urutkan   = isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';

$kategori_terms = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$metode_terms   = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$lokasi_terms   = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );

$base_args = array(
	'q'        => $q_search,
	'kategori' => $q_kategori,
	'metode'   => $q_metode,
	'lokasi'   => $q_lokasi,
	'urutkan'  => $q_urutkan,
	'per_page' => 12,
	'paged'    => 1,
);

$sertifikasi_query     = fc_query_pelatihan_section( 'sertifikasi', $base_args );
$non_sertifikasi_query = fc_query_pelatihan_section( 'non-sertifikasi', $base_args );
?>

<!-- Hero Banner (Design 1.1) -->
<section class="fc-hero-catalog">
	<div class="fc-hero-bg" style="background-image: url('<?php echo esc_url( FC_THEME_URI . '/assets/images/hero-safety.jpg' ); ?>');"></div>
	<div class="fc-hero-overlay"></div>
	<div class="fc-container fc-hero-content">
		<div class="fc-hero-text-wrap" data-aos="fade-up">
			<span class="fc-hero-eyebrow">Program Pelatihan</span>
			<h1 class="fc-hero-title">
				<span class="fc-hero-bar" aria-hidden="true"></span>
				<span>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</span>
			</h1>
		</div>
	</div>
</section>

<!-- Search & Filter Bar (Design 1.1) -->
<section class="fc-filter-bar-section">
	<div class="fc-container">
		<form class="fc-filter-form" id="fc-catalog-filter-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="fc-search-row">
				<div class="fc-search-input-wrap">
					<svg class="fc-search-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
					<input
						type="text"
						name="q"
						id="fc-filter-q"
						value="<?php echo esc_attr( $q_search ); ?>"
						placeholder="Cari pelatihan atau kompetensi..."
					/>
				</div>
				<button type="submit" class="fc-btn fc-btn-primary fc-btn-pill">Cari Pelatihan</button>
			</div>

			<div class="fc-filter-pills">
				<div class="fc-select-pill">
					<select name="kategori" id="fc-filter-kategori" aria-label="Kategori">
						<option value="">Kategori</option>
						<?php if ( ! is_wp_error( $kategori_terms ) ) : ?>
							<?php foreach ( $kategori_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $q_kategori, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<select name="metode" id="fc-filter-metode" aria-label="Metode">
						<option value="">Metode</option>
						<?php if ( ! is_wp_error( $metode_terms ) ) : ?>
							<?php foreach ( $metode_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $q_metode, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<select name="sertifikasi" id="fc-filter-sertifikasi" aria-label="Sertifikasi">
						<option value="">Sertifikasi</option>
						<option value="sertifikasi" <?php selected( $q_sertif, 'sertifikasi' ); ?>>Sertifikasi</option>
						<option value="non-sertifikasi" <?php selected( $q_sertif, 'non-sertifikasi' ); ?>>Non Sertifikasi</option>
					</select>
				</div>

				<div class="fc-select-pill">
					<select name="lokasi" id="fc-filter-lokasi" aria-label="Lokasi">
						<option value="">Lokasi</option>
						<?php if ( ! is_wp_error( $lokasi_terms ) ) : ?>
							<?php foreach ( $lokasi_terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $q_lokasi, $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						<?php endif; ?>
					</select>
				</div>

				<div class="fc-select-pill">
					<select name="urutkan" id="fc-filter-urutkan" aria-label="Urutkan">
						<option value="terbaru" <?php selected( $q_urutkan, 'terbaru' ); ?>>Urutkan</option>
						<option value="az" <?php selected( $q_urutkan, 'az' ); ?>>Nama (A - Z)</option>
						<option value="za" <?php selected( $q_urutkan, 'za' ); ?>>Nama (Z - A)</option>
						<option value="terlama" <?php selected( $q_urutkan, 'terlama' ); ?>>Terlama</option>
					</select>
				</div>

				<button type="button" class="fc-reset-filter-btn" id="fc-reset-filters" hidden>Reset Filter</button>
			</div>
		</form>
	</div>
</section>

<!-- Section 1: Sertifikasi -->
<section class="fc-catalog-section fc-bg-white" id="sertifikasi" <?php echo ( 'non-sertifikasi' === $q_sertif ) ? 'hidden' : ''; ?>>
	<div class="fc-container">
		<div class="fc-section-header">
			<h2 class="fc-section-title">Sertifikasi</h2>
		</div>

		<div class="fc-cards-grid" id="fc-grid-sertifikasi">
			<?php
			if ( $sertifikasi_query->have_posts() ) :
				while ( $sertifikasi_query->have_posts() ) :
					$sertifikasi_query->the_post();
					echo fc_render_pelatihan_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
			else :
				echo '<div class="fc-empty-state"><p>Belum ada program pelatihan sertifikasi.</p></div>';
			endif;
			?>
		</div>

		<div id="fc-pagination-sertifikasi">
			<?php echo fc_render_pagination( 1, $sertifikasi_query->max_num_pages, 'sertifikasi' ); ?>
		</div>
	</div>
</section>

<!-- Section 2: Non Sertifikasi -->
<section class="fc-catalog-section fc-bg-tinted" id="non-sertifikasi" <?php echo ( 'sertifikasi' === $q_sertif ) ? 'hidden' : ''; ?>>
	<div class="fc-bg-motif" aria-hidden="true"></div>
	<div class="fc-container">
		<div class="fc-section-header">
			<h2 class="fc-section-title">Non Sertifikasi</h2>
		</div>

		<div class="fc-cards-grid" id="fc-grid-non-sertifikasi">
			<?php
			if ( $non_sertifikasi_query->have_posts() ) :
				while ( $non_sertifikasi_query->have_posts() ) :
					$non_sertifikasi_query->the_post();
					echo fc_render_pelatihan_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
			else :
				echo '<div class="fc-empty-state"><p>Belum ada program pelatihan non sertifikasi.</p></div>';
			endif;
			?>
		</div>

		<div id="fc-pagination-non-sertifikasi">
			<?php echo fc_render_pagination( 1, $non_sertifikasi_query->max_num_pages, 'non-sertifikasi' ); ?>
		</div>
	</div>
</section>
