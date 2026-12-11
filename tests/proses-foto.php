<?php
/**
 * Test foto "Cara kami bekerja" per langkah (tema mea-orbit 0.11.0): sub-field foto_id /
 * foto_alt di repeater langkah, template-parts/layanan/cara-kerja.php, dan
 * template-parts/global/proses.php. Jalankan: php tests/proses-foto.php
 *
 * @package MEA_Orbit
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'MEA_ORBIT_VERSION', '0.11.0' );
define( 'MEA_ORBIT_URI', 'https://contoh.id/tema' );
function add_action() {}
function add_filter() {}
function __( $text ) {
	return $text;
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}
function esc_attr( $text ) {
	return esc_html( $text );
}
function esc_url( $url ) {
	return esc_html( $url );
}
function esc_html_e( $text ) {
	echo esc_html( $text );
}
function absint( $value ) {
	return abs( (int) $value );
}
function sanitize_text_field( $text ) {
	return trim( strip_tags( (string) $text ) );
}
function sanitize_textarea_field( $text ) {
	return trim( strip_tags( (string) $text ) );
}
function add_query_arg( $key, $value, $url ) {
	return $url . '?' . $key . '=' . $value;
}
function wp_parse_args( $args, $defaults ) {
	return array_merge( $defaults, $args );
}
// Lampiran 1–899 = gambar, 900+ = bukan gambar (mis. video atau terhapus).
function wp_attachment_is_image( $id ) {
	return $id > 0 && $id < 900;
}
function wp_get_attachment_image( $id, $size, $icon, $attr ) {
	$GLOBALS['img_calls'][] = array( $id, $size, $attr );
	$attr = array_merge( array( 'alt' => "alt-media-$id" ), $attr );
	$html = '<img src="https://contoh.id/' . $id . '-1024x683.jpg" width="1024" height="683" srcset="https://contoh.id/' . $id . '-1024x683.jpg 1024w"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . $k . '="' . esc_attr( $v ) . '"';
	}
	return $html . ' />';
}
$GLOBALS['meta'] = array();
function get_queried_object_id() {
	return 1;
}
function get_post_meta( $id, $key ) {
	return $GLOBALS['meta'][ substr( $key, 4 ) ] ?? '';
}
function get_template_part( $slug, $name = null, $args = array() ) {
	if ( false !== strpos( $slug, 'kutipan' ) ) {
		return;
	}
	$GLOBALS['proses_args'] = $args;
	include dirname( __DIR__ ) . '/wp-content/themes/mea-orbit/' . $slug . '.php';
}
require dirname( __DIR__ ) . '/wp-content/themes/mea-orbit/inc/orbit.php';
require dirname( __DIR__ ) . '/wp-content/themes/mea-orbit/inc/fields.php';

$failed = 0;
$total  = 0;
function t( $name, $expected, $actual ) {
	global $failed, $total;
	++$total;
	if ( $expected === $actual ) {
		echo "  ok   $name\n";
		return;
	}
	++$failed;
	echo "  GAGAL $name\n    harap: " . var_export( $expected, true ) . "\n    dapat: " . var_export( $actual, true ) . "\n";
}
function render_layanan( $langkah ) {
	$GLOBALS['meta']      = array( 'langkah' => $langkah );
	$GLOBALS['img_calls'] = array();
	ob_start();
	include dirname( __DIR__ ) . '/wp-content/themes/mea-orbit/template-parts/layanan/cara-kerja.php';
	return ob_get_clean();
}
function render_proses( $args ) {
	$GLOBALS['img_calls'] = array();
	ob_start();
	include dirname( __DIR__ ) . '/wp-content/themes/mea-orbit/template-parts/global/proses.php';
	return ob_get_clean();
}
function langkah( $n, $extra = array() ) {
	return array_merge(
		array(
			'judul'     => "Langkah $n",
			'deskripsi' => "Deskripsi $n",
		),
		$extra
	);
}

echo "Field langkah\n";
$def = mea_orbit_all_field_defs()['langkah'];
t( 'label repeater', 'Cara kerja: 5 langkah (versi ringkas, foto per langkah opsional)', $def['label'] );
t( 'urutan sub-field', array( 'judul', 'deskripsi', 'foto_id', 'foto_alt' ), array_keys( $def['fields'] ) );
$schema = mea_orbit_field_schema( $def );
t( 'skema REST foto_id integer', array( 'type' => 'integer' ), $schema['items']['properties']['foto_id'] );
t( 'skema REST foto_alt string', array( 'type' => 'string' ), $schema['items']['properties']['foto_alt'] );
t( 'skema tetap additionalProperties false', false, $schema['items']['additionalProperties'] );
$clean = mea_orbit_sanitize_field( array( langkah( 1 ) ), $def );
t( 'baris lama tanpa foto: default 0 / kosong', array( langkah( 1, array( 'foto_id' => 0, 'foto_alt' => '' ) ) ), $clean );
$clean = mea_orbit_sanitize_field( array( langkah( 1, array( 'foto_id' => '42', 'foto_alt' => ' <b>Alt</b> ' ) ) ), $def );
t( 'foto_id → absint, foto_alt → teks bersih', array( 42, 'Alt' ), array( $clean[0]['foto_id'], $clean[0]['foto_alt'] ) );
t( 'baris kosong tetap dibuang', array(), mea_orbit_sanitize_field( array( array( 'foto_id' => '0', 'foto_alt' => '' ) ), $def ) );

echo "Layanan tanpa foto_id (sama dengan 0.10.x)\n";
$steps = array( langkah( 1 ), langkah( 2 ), langkah( 3 ), langkah( 4 ), langkah( 5 ), langkah( 6 ) );
$html  = render_layanan( $steps );
t( '6 picture', 6, substr_count( $html, '<picture' ) );
t( 'semua foto bawaan (source 800)', 6, substr_count( $html, '<source media="(max-width: 767px)"' ) );
t( 'langkah 6 berulang ke langkah-1', 2, substr_count( $html, 'proses/langkah-1-1024.webp' ) );
t( 'alt foto bawaan kosong', 6, substr_count( $html, 'alt=""' ) );
t( 'tanpa wp_get_attachment_image', array(), $GLOBALS['img_calls'] );
t( 'picture pertama aktif', 1, substr_count( $html, '<picture class="is-active">' ) );
t( 'argumen foto: id 0 per langkah', array_fill( 0, 6, array( 'id' => 0, 'alt' => '' ) ), $GLOBALS['proses_args']['foto'] );
$html2 = render_layanan( array( langkah( 1, array( 'foto_id' => 0, 'foto_alt' => 'Alt tanpa foto' ) ) ) );
t( 'foto_alt tanpa foto_id: foto bawaan tetap alt kosong', true, false !== strpos( $html2, 'alt=""' ) && false === strpos( $html2, 'Alt tanpa foto' ) );

echo "Layanan dengan foto_id di sebagian langkah\n";
$html = render_layanan(
	array(
		langkah( 1, array( 'foto_id' => 101, 'foto_alt' => 'Alt kustom' ) ),
		langkah( 2 ),
		langkah( 3, array( 'foto_id' => 102, 'foto_alt' => '' ) ),
		langkah( 4, array( 'foto_id' => 950, 'foto_alt' => 'Bukan gambar' ) ),
		langkah( 5 ),
	)
);
t( '5 picture (wrapper tetap ada)', 5, substr_count( $html, '<picture' ) );
t( 'picture pertama (Media Library) aktif', true, 1 === preg_match( '/<picture class="is-active">\s*<img src="https:\/\/contoh\.id\/101-/', $html ) );
t( '2 foto Media Library', array( 101, 102 ), array_column( $GLOBALS['img_calls'], 0 ) );
t( 'ukuran large', array( 'large', 'large' ), array_column( $GLOBALS['img_calls'], 1 ) );
t( 'srcset WordPress', 2, substr_count( $html, 'srcset="https://contoh.id/10' ) );
t( 'sizes', 2, substr_count( $html, 'sizes="(max-width: 767px) 100vw, 50vw"' ) );
t( 'lazy + async', array( 'lazy', 'async' ), array( $GLOBALS['img_calls'][0][2]['loading'], $GLOBALS['img_calls'][0][2]['decoding'] ) );
t( 'alt dari foto_alt', 'Alt kustom', $GLOBALS['img_calls'][0][2]['alt'] );
t( 'foto_alt kosong → alt Media Library', true, false !== strpos( $html, 'alt="alt-media-102"' ) );
t( 'Media Library tanpa <source>', 3, substr_count( $html, '<source' ) );
t( 'langkah 2 dan 5 foto bawaan sesuai urutan', true, false !== strpos( $html, 'langkah-2-1024.webp' ) && false !== strpos( $html, 'langkah-5-1024.webp' ) );
t( 'lampiran bukan gambar → foto bawaan langkah-4, alt kosong', true, 1 === preg_match( '/langkah-4-1024\.webp\?v=0\.11\.0" width="1024" height="1024" alt=""/', $html ) );
t( 'alt lampiran bukan gambar tidak dipakai', false, strpos( $html, 'Bukan gambar' ) );

echo "Homepage (file + alt, tanpa id)\n";
$fotos = mea_orbit_proses_foto();
$html  = render_proses(
	array(
		'langkah' => array_map(
			fn( $f ) => array(
				'judul'     => $f['judul'],
				'deskripsi' => 'd',
			),
			$fotos
		),
		'foto'    => $fotos,
	)
);
t( '5 foto bawaan', 5, substr_count( $html, '<source' ) );
t( 'alt homepage tetap', true, false !== strpos( $html, 'alt="Tim MEA Agency membaca laporan toko klien saat riset awal"' ) );
t( 'tanpa wp_get_attachment_image', array(), $GLOBALS['img_calls'] );

echo "\n$total kasus, $failed gagal\n";
exit( $failed ? 1 : 0 );
