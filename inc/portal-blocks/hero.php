<?php
/**
 * Blok portal: berita utama.
 *
 * @var array $d Data dari mafadev_portal_data().
 */
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
<?php if ( $d['fallback'] && current_user_can( 'edit_posts' ) ) : ?>
	<div class="pt-notice">Belum ada artikel bertag <b><?php echo $e( implode( ', ', MAFADEV_PORTAL_TAGS ) ); ?></b>. Menampilkan artikel terbaru sebagai contoh. Beri tag tersebut pada artikel yang ingin tampil di portal.</div>
<?php endif; ?>

<?php if ( ! $hero ) : ?>
	<section class="pt-empty"><h1>Berita</h1><p>Belum ada berita untuk topik ini. <a href="<?php echo esc_url( $base ); ?>">Lihat semua berita</a></p></section>
<?php else : ?>

<!-- 1. HERO / BERITA UTAMA -->
<section class="pt-hero">
	<div class="pt-hero-text" data-reveal>
		<span class="pt-label">Berita Utama</span>
		<h1><a href="<?php echo esc_url( get_permalink( $hero ) ); ?>"><?php echo $e( get_the_title( $hero ) ); ?></a></h1>
		<p><?php echo $e( wp_trim_words( get_the_excerpt( $hero ), 32 ) ); ?></p>
		<?php echo mafadev_portal_meta( $hero ); // phpcs:ignore ?>
		<a class="pt-btn pt-btn-outline" href="<?php echo esc_url( get_permalink( $hero ) ); ?>">Baca selengkapnya <span>&rarr;</span></a>
	</div>
	<a class="pt-hero-img" href="<?php echo esc_url( get_permalink( $hero ) ); ?>" data-reveal>
		<?php echo has_post_thumbnail( $hero ) ? get_the_post_thumbnail( $hero, 'large' ) : '<span class="pt-noimg"></span>'; // phpcs:ignore ?>
	</a>
</section>
<?php endif; ?>
