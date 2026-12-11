<?php
/**
 * Layanan · cara kerja (versi ringkas) + kutipan.
 *
 * Foto per langkah dari field `foto_id` / `foto_alt` repeater langkah. Langkah tanpa
 * foto (id 0) memakai foto bawaan tema di template-parts/global/proses.php.
 *
 * @package MEA_Orbit
 */

defined( 'ABSPATH' ) || exit;

$mea_orbit_steps = (array) mea_orbit_meta( 'langkah' );
if ( ! $mea_orbit_steps ) {
	return;
}

// Satu item foto per langkah, urutan sama dengan langkah. Alt hanya dikirim bila fotonya
// gambar Media Library yang ada, supaya foto bawaan (cadangan) tetap beralt kosong.
$mea_orbit_fotos = array();
foreach ( $mea_orbit_steps as $mea_orbit_step ) {
	$mea_orbit_step    = (array) $mea_orbit_step;
	$mea_orbit_foto_id = absint( $mea_orbit_step['foto_id'] ?? 0 );
	$mea_orbit_ada     = $mea_orbit_foto_id && wp_attachment_is_image( $mea_orbit_foto_id );
	$mea_orbit_fotos[] = array(
		'id'  => $mea_orbit_ada ? $mea_orbit_foto_id : 0,
		'alt' => $mea_orbit_ada ? (string) ( $mea_orbit_step['foto_alt'] ?? '' ) : '',
	);
}
?>
<section class="sec paper" id="cara-kerja" aria-labelledby="judul-proses">
	<div class="wrap">
		<div class="sec-head"><h2 id="judul-proses"><?php esc_html_e( 'Cara kami bekerja', 'mea-orbit' ); ?></h2></div>
		<?php
		get_template_part(
			'template-parts/global/proses',
			null,
			array(
				'langkah' => $mea_orbit_steps,
				'foto'    => $mea_orbit_fotos,
			)
		);
		get_template_part( 'template-parts/global/kutipan', null, array( 'id' => (string) mea_orbit_meta( 'kutipan_id' ) ) );
		?>
	</div>
</section>
