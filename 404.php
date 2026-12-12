<?php
/**
 * 404 Not Found Template
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<main class="fc-generic-page">
	<div class="fc-container fc-404-wrap">
		<span class="fc-404-code">404</span>
		<h1>Halaman Tidak Ditemukan</h1>
		<p>Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn-primary fc-btn-pill">Kembali ke Program Pelatihan</a>
	</div>
</main>

<?php
get_footer();
