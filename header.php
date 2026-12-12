<?php
/**
 * Theme Header
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_hero_header = is_front_page() || is_home() || is_post_type_archive( 'pelatihan' ) || is_tax( array( 'sertifikasi_pelatihan', 'kategori_pelatihan', 'metode_pelatihan', 'lokasi_pelatihan' ) );
$header_class   = $is_hero_header ? 'fc-header is-transparent' : 'fc-header is-solid';
$reg_page       = get_page_by_path( 'pendaftaran-pelatihan' );
$reg_page_url   = $reg_page ? get_permalink( $reg_page ) : home_url( '/pendaftaran-pelatihan/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="<?php echo esc_attr( $header_class ); ?>" id="fc-header">
	<div class="fc-container fc-header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<span class="fc-logo-mark">
					<span class="fc-logo-top">FRESH</span>
					<span class="fc-logo-bottom">consultant</span>
				</span>
			<?php endif; ?>
		</a>

		<nav class="fc-nav" id="fc-nav" aria-label="Menu Utama">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'fc-nav-list',
						'fallback_cb'    => 'fc_fallback_primary_menu',
					)
				);
			} else {
				fc_fallback_primary_menu();
			}
			?>
		</nav>

		<div class="fc-header-actions">
			<button type="button" class="fc-icon-btn" id="fc-search-toggle" aria-label="Cari Pelatihan">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
			</button>
			<a href="<?php echo esc_url( $reg_page_url ); ?>" class="fc-btn fc-btn-primary fc-btn-sm">
				Hubungi Kami
			</a>
			<button type="button" class="fc-mobile-toggle" id="fc-mobile-toggle" aria-label="Buka Menu" aria-expanded="false">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>

	<!-- Expandable Header Search Overlay -->
	<div class="fc-search-overlay" id="fc-search-overlay" aria-hidden="true">
		<div class="fc-container fc-search-overlay-inner">
			<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" class="fc-header-search-form">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
				<input type="text" name="q" placeholder="Cari program pelatihan atau sertifikasi K3..." autocomplete="off" />
				<button type="submit" class="fc-btn fc-btn-primary fc-btn-sm">Cari</button>
				<button type="button" class="fc-search-close" id="fc-search-close" aria-label="Tutup Pencarian">&times;</button>
			</form>
		</div>
	</div>
</header>
