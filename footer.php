<?php
/**
 * Theme Footer
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$reg_page     = get_page_by_path( 'pendaftaran-pelatihan' );
$reg_page_url = $reg_page ? get_permalink( $reg_page ) : home_url( '/pendaftaran-pelatihan/' );
?>

<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer-grid">
			<!-- Left Column: Brand & Address -->
			<div class="fc-footer-brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-logo is-footer" aria-label="Fresh Consultant">
					<span class="fc-logo-mark">
						<span class="fc-logo-top">FRESH</span>
						<span class="fc-logo-bottom">consultant</span>
					</span>
				</a>

				<h4 class="fc-footer-company">PT FRESH GALANG MANDIRI</h4>
				<p class="fc-footer-address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>

				<div class="fc-footer-divider"></div>

				<div class="fc-footer-accreditation">
					<div class="fc-accred-group">
						<span class="fc-accred-label">Terdaftar di</span>
						<div class="fc-alpk3-badge">
							<span class="fc-alpk3-dot" aria-hidden="true"></span>
							<span><strong>ALPK3</strong><small>INDONESIA</small></span>
						</div>
					</div>
					<div class="fc-accred-group">
						<span class="fc-accred-label">Tersertifikasi</span>
						<div class="fc-iso-badges">
							<div class="fc-iso-badge" title="ISO 9001:2015">
								<span>ISO</span>
								<small>9001:2015</small>
							</div>
							<div class="fc-iso-badge" title="ISO 45001:2018">
								<span>ISO</span>
								<small>45001:2018</small>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Middle Column: Navigasi -->
			<div class="fc-footer-nav">
				<h4 class="fc-footer-heading">Navigasi</h4>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#tentang' ) ); ?>">Tentang Kami</a></li>
					<li><a href="<?php echo esc_url( $reg_page_url ); ?>">Kontak</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>">Artikel</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#aktivitas' ) ); ?>">Aktivitas</a></li>
				</ul>
			</div>

			<!-- Right Column: Butuh Bantuan? -->
			<div class="fc-footer-contact">
				<h4 class="fc-footer-heading">Butuh bantuan?</h4>
				<div class="fc-contact-item">
					<span class="fc-contact-icon" aria-hidden="true">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
					</span>
					<div>
						<span class="fc-contact-label">Kontak</span>
						<a href="tel:02744221986" class="fc-contact-value">(0274) 422-1986</a>
					</div>
				</div>
				<div class="fc-contact-item">
					<span class="fc-contact-icon" aria-hidden="true">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
					</span>
					<div>
						<span class="fc-contact-label">Email</span>
						<a href="mailto:fresh_consultant@yahoo.com" class="fc-contact-value">fresh_consultant@yahoo.com</a>
					</div>
				</div>
			</div>
		</div>

		<div class="fc-footer-bottom">
			<p class="fc-copyright">Copyright <?php echo esc_html( date( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</p>
			<div class="fc-social-links">
				<a href="#linkedin" class="fc-social-btn" aria-label="LinkedIn">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"></path><circle cx="4" cy="4" r="2"></circle></svg>
				</a>
				<a href="#instagram" class="fc-social-btn" aria-label="Instagram">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
				</a>
				<a href="#facebook" class="fc-social-btn" aria-label="Facebook">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
				</a>
				<a href="#youtube" class="fc-social-btn" aria-label="YouTube">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#04112E"></polygon></svg>
				</a>
				<a href="#tiktok" class="fc-social-btn" aria-label="TikTok">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"></path></svg>
				</a>
			</div>
		</div>
	</div>
</footer>

<!-- Global Toast Notification Container -->
<div class="fc-toast-container" id="fc-toast-container" aria-live="polite"></div>

<?php wp_footer(); ?>
</body>
</html>
