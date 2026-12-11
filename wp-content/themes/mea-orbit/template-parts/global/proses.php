<?php
/**
 * Cara kerja: kotak sticky berisi foto per langkah + daftar langkah.
 *
 * Argumen:
 * - langkah: array judul, deskripsi.
 * - foto (opsional): satu item per langkah, urutan sama dengan langkah. Kunci item:
 *   - id: ID lampiran Media Library (halaman layanan, field `foto_id`). Bila berisi gambar
 *     yang ada, gambar itu yang tampil (ukuran large + srcset WordPress). Alt dari kunci
 *     alt; kosong = alt di Media Library.
 *   - file: foto bawaan tema `langkah-1` … `langkah-5` (homepage).
 *   - alt: alt foto (lihat id di atas; untuk foto bawaan dipakai apa adanya).
 *   Tanpa id yang valid dan tanpa file, foto bawaan berurutan langkah-1 … langkah-5,
 *   berulang bila lebih dari lima langkah, dengan alt dari argumen (kosong di halaman
 *   layanan).
 *
 * Foto langkah aktif berganti lewat assets/js/motion.js (crossfade CSS pada
 * `.proses-stack picture`, jadi setiap foto tetap dibungkus <picture>). Tanpa
 * JavaScript foto langkah pertama yang tampil. Langkah selalu HTML.
 *
 * @package MEA_Orbit
 */

defined( 'ABSPATH' ) || exit;

$mea_orbit_steps = array_values( (array) ( $args['langkah'] ?? array() ) );
if ( ! $mea_orbit_steps ) {
	return;
}
$mea_orbit_fotos = (array) ( $args['foto'] ?? array() );
?>
<div class="proses" data-motion="proses">
	<div class="proses-visual">
		<div class="proses-stack">
			<?php
			foreach ( $mea_orbit_steps as $mea_orbit_i => $mea_orbit_step ) :
				$mea_orbit_f   = (array) ( $mea_orbit_fotos[ $mea_orbit_i ] ?? array() );
				$mea_orbit_alt = (string) ( $mea_orbit_f['alt'] ?? '' );

				// Foto Media Library per langkah (halaman layanan).
				$mea_orbit_foto_id   = absint( $mea_orbit_f['id'] ?? 0 );
				$mea_orbit_foto_html = $mea_orbit_foto_id && wp_attachment_is_image( $mea_orbit_foto_id )
					? mea_orbit_img(
						$mea_orbit_foto_id,
						'large',
						array(
							'alt'      => $mea_orbit_alt,
							'loading'  => 'lazy',
							'decoding' => 'async',
							'sizes'    => '(max-width: 767px) 100vw, 50vw',
						)
					)
					: '';
				if ( '' !== $mea_orbit_foto_html ) :
					?>
				<picture<?php echo 0 === $mea_orbit_i ? ' class="is-active"' : ''; ?>>
					<?php echo $mea_orbit_foto_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML dari wp_get_attachment_image(), atribut sudah di-escape. ?>
				</picture>
					<?php
					continue;
				endif;

				// Cadangan: foto bawaan tema.
				$mea_orbit_file = (string) ( $mea_orbit_f['file'] ?? '' );
				if ( ! preg_match( '/^langkah-[1-5]$/', $mea_orbit_file ) ) {
					$mea_orbit_file = 'langkah-' . ( ( $mea_orbit_i % 5 ) + 1 );
				}
				?>
				<picture<?php echo 0 === $mea_orbit_i ? ' class="is-active"' : ''; ?>>
					<source media="(max-width: 767px)" srcset="<?php echo esc_url( mea_orbit_foto_url( 'proses/' . $mea_orbit_file . '-800.webp' ) ); ?>" width="800" height="800">
					<img src="<?php echo esc_url( mea_orbit_foto_url( 'proses/' . $mea_orbit_file . '-1024.webp' ) ); ?>" width="1024" height="1024" alt="<?php echo esc_attr( $mea_orbit_alt ); ?>" loading="lazy" decoding="async">
				</picture>
			<?php endforeach; ?>
		</div>
	</div>
	<ol class="steps">
		<?php foreach ( $mea_orbit_steps as $mea_orbit_i => $mea_orbit_step ) : ?>
			<li<?php echo 0 === $mea_orbit_i ? ' class="is-active"' : ''; ?>><h3><?php echo esc_html( $mea_orbit_step['judul'] ); ?></h3><p><?php echo esc_html( $mea_orbit_step['deskripsi'] ); ?></p></li>
		<?php endforeach; ?>
	</ol>
</div>
