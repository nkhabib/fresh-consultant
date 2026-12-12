<?php
/**
 * Template Name: Pendaftaran Pelatihan (Multi-Step - Design 1.3)
 *
 * @package Fresh_Consultant
 */

get_header();

$prefill_pelatihan = isset( $_GET['pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['pelatihan'] ) ) : '';
?>

<main class="fc-registration-page">
	<div class="fc-container">
		<div class="fc-reg-card" data-aos="fade-up">
			<!-- Left Panel (Dark Navy Gradient + Engineer Cutout) -->
			<div class="fc-reg-left">
				<div class="fc-reg-rings" aria-hidden="true"></div>
				<div class="fc-reg-left-copy">
					<h1>Pendaftaran<br />Pelatihan</h1>
					<p>Lengkapi data secara bertahap</p>
				</div>
				<div class="fc-reg-left-photo">
					<img src="<?php echo esc_url( FC_THEME_URI . '/assets/images/engineer-tablet.jpg' ); ?>" alt="Konsultan Pelatihan K3 Fresh Consultant" />
				</div>
			</div>

			<!-- Right Panel (3-Step Interactive Form) -->
			<div class="fc-reg-right">
				<div id="fc-multistep-wrapper">
					<h2 class="fc-reg-title">Daftarkan kebutuhan pelatihan Anda</h2>

					<!-- 3-Segment Progress Bar -->
					<div class="fc-progress-wrap">
						<div class="fc-progress-bars">
							<span class="fc-progress-seg is-active" data-step="1"></span>
							<span class="fc-progress-seg" data-step="2"></span>
							<span class="fc-progress-seg" data-step="3"></span>
						</div>
						<div class="fc-progress-meta">
							<span id="fc-step-counter">Langkah 1 dari 3</span>
							<span id="fc-step-name">Kebutuhan Pelatihan</span>
						</div>
					</div>

					<form id="fc-multistep-form" class="fc-form" novalidate>
						<input type="hidden" name="form_type" value="multistep" />

						<!-- Step 1: Kebutuhan Pelatihan -->
						<div class="fc-form-step is-active" data-step="1" data-label="Kebutuhan Pelatihan">
							<h3 class="fc-step-subheading">Informasi Pelatihan</h3>

							<div class="fc-form-row-2">
								<div class="fc-form-group">
									<label for="ms_judul_pelatihan">Judul Pelatihan</label>
									<input
										type="text"
										id="ms_judul_pelatihan"
										name="judul_pelatihan"
										value="<?php echo esc_attr( $prefill_pelatihan ); ?>"
										placeholder="Masukan judul pelatihan"
									/>
									<span class="fc-field-error"></span>
								</div>
								<div class="fc-form-group">
									<label for="ms_jumlah_peserta">Jumlah Peserta</label>
									<input
										type="text"
										id="ms_jumlah_peserta"
										name="jumlah_peserta"
										placeholder="Contoh : 10 Peserta"
									/>
									<span class="fc-field-error"></span>
								</div>
							</div>

							<div class="fc-form-group">
								<label for="ms_nama_perusahaan">Nama Perusahaan <span class="fc-req">*</span></label>
								<input
									type="text"
									id="ms_nama_perusahaan"
									name="nama_perusahaan"
									placeholder="Masukan nama perusahaan"
									required
								/>
								<span class="fc-field-error"></span>
							</div>

							<div class="fc-step-actions is-end">
								<button type="button" class="fc-btn fc-btn-primary fc-btn-pill fc-next-step">
									<span>Selanjutnya</span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</button>
							</div>
						</div>

						<!-- Step 2: Data Kontak & PIC -->
						<div class="fc-form-step" data-step="2" data-label="Data Kontak & PIC">
							<h3 class="fc-step-subheading">Informasi Penanggung Jawab (PIC)</h3>

							<div class="fc-form-row-2">
								<div class="fc-form-group">
									<label for="ms_nama_lengkap">Nama Lengkap PIC <span class="fc-req">*</span></label>
									<input
										type="text"
										id="ms_nama_lengkap"
										name="nama_lengkap"
										placeholder="Masukkan nama lengkap"
										required
									/>
									<span class="fc-field-error"></span>
								</div>
								<div class="fc-form-group">
									<label for="ms_jabatan">Jabatan / Divisi</label>
									<input
										type="text"
										id="ms_jabatan"
										name="jabatan"
										placeholder="Contoh : HRD / HSE Manager"
									/>
									<span class="fc-field-error"></span>
								</div>
							</div>

							<div class="fc-form-row-2">
								<div class="fc-form-group">
									<label for="ms_email">Email <span class="fc-req">*</span></label>
									<input
										type="email"
										id="ms_email"
										name="email"
										placeholder="nama@perusahaan.co.id"
										required
									/>
									<span class="fc-field-error"></span>
								</div>
								<div class="fc-form-group">
									<label for="ms_no_hp">No. HP / WhatsApp <span class="fc-req">*</span></label>
									<input
										type="tel"
										id="ms_no_hp"
										name="no_hp"
										placeholder="0812xxxxxxxx"
										required
									/>
									<span class="fc-field-error"></span>
								</div>
							</div>

							<div class="fc-form-group">
								<label for="ms_metode">Metode Pelatihan yang Diinginkan</label>
								<select id="ms_metode" name="metode">
									<option value="Tatap Muka (Offline)">Tatap Muka (Offline)</option>
									<option value="Online">Online (Live Webinar)</option>
									<option value="In-House Training">In-House Training</option>
								</select>
							</div>

							<div class="fc-step-actions">
								<button type="button" class="fc-btn fc-btn-outline fc-btn-pill fc-prev-step">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
									<span>Kembali</span>
								</button>
								<button type="button" class="fc-btn fc-btn-primary fc-btn-pill fc-next-step">
									<span>Selanjutnya</span>
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</button>
							</div>
						</div>

						<!-- Step 3: Jadwal & Konfirmasi -->
						<div class="fc-form-step" data-step="3" data-label="Jadwal & Konfirmasi">
							<h3 class="fc-step-subheading">Jadwal &amp; Konfirmasi</h3>

							<div class="fc-form-row-2">
								<div class="fc-form-group">
									<label for="ms_tanggal">Rencana Tanggal Pelatihan</label>
									<input
										type="date"
										id="ms_tanggal"
										name="tanggal_rencana"
									/>
								</div>
								<div class="fc-form-group">
									<label for="ms_kota">Lokasi / Kota</label>
									<input
										type="text"
										id="ms_kota"
										name="kota"
										placeholder="Contoh : Yogyakarta"
									/>
								</div>
							</div>

							<div class="fc-form-group">
								<label for="ms_pesan">Catatan Tambahan</label>
								<textarea
									id="ms_pesan"
									name="pesan"
									rows="2"
									placeholder="Tuliskan kebutuhan khusus atau pertanyaan Anda (opsional)"
								></textarea>
							</div>

							<div class="fc-summary-box" id="fc-reg-summary">
								<h4>Ringkasan Pendaftaran</h4>
								<dl class="fc-summary-list" id="fc-summary-list"></dl>
							</div>

							<div class="fc-form-alert" id="fc-multistep-alert" hidden></div>

							<div class="fc-step-actions">
								<button type="button" class="fc-btn fc-btn-outline fc-btn-pill fc-prev-step">
									<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
									<span>Kembali</span>
								</button>
								<button type="submit" class="fc-btn fc-btn-primary fc-btn-pill" id="fc-multistep-submit-btn">
									<span class="fc-btn-text">Kirim Pendaftaran</span>
									<span class="fc-btn-spinner" hidden></span>
								</button>
							</div>
						</div>
					</form>
				</div>

				<!-- Animated Success State -->
				<div class="fc-reg-success" id="fc-multistep-success" hidden>
					<div class="fc-success-icon">
						<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
					</div>
					<h3>Pendaftaran Berhasil Dikirim!</h3>
					<p>Terima kasih telah mendaftar bersama <strong>Fresh Consultant</strong>. Tim konsultan kami akan segera menghubungi Anda.</p>
					<div class="fc-ref-badge">Kode Referensi: <strong id="fc-success-ref">-</strong></div>
					<div class="fc-success-actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="fc-btn fc-btn-outline fc-btn-pill">Lihat Program Lain</a>
						<button type="button" class="fc-btn fc-btn-primary fc-btn-pill" id="fc-reset-multistep">Daftar Lagi</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
