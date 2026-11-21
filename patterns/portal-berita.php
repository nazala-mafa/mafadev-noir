<?php
/**
 * Title: Portal Berita
 * Slug: mafadev-noir/portal-berita
 * Inserter: no
 *
 * Tampilan portal berita. Data dari mafadev_portal_data() (inc/portal.php).
 */
$d    = mafadev_portal_data();
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
<main class="pt">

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

	<!-- 2. SOROTAN (band merah) -->
	<?php if ( $d['spot'] ) : ?>
	<section class="pt-band">
		<div class="pt-wrap">
			<div class="pt-band-grid">
				<?php foreach ( $d['spot'] as $p ) : $c = get_the_category( $p->ID ); ?>
					<a class="pt-spot" href="<?php echo esc_url( get_permalink( $p ) ); ?>" data-reveal>
						<span class="pt-spot-cat"><?php echo $e( $c ? $c[0]->name : 'Berita' ); ?></span>
						<b><?php echo $e( get_the_title( $p ) ); ?></b>
						<small><?php echo $e( get_the_date( 'j M Y', $p ) ); ?> &middot; Baca &rarr;</small>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<div class="pt-wrap">

		<!-- 3. TOPIK CEPAT (kategori) -->
		<?php if ( $d['cats'] ) : ?>
		<section class="pt-tiles" aria-label="Jelajahi kategori">
			<?php foreach ( array_slice( $d['cats'], 0, 4 ) as $c ) : ?>
				<a class="pt-tile" href="<?php echo esc_url( get_category_link( $c ) ); ?>" data-reveal>
					<i><?php echo $e( mb_strtoupper( mb_substr( $c->name, 0, 1 ) ) ); ?></i>
					<span><?php echo $e( html_entity_decode( $c->name ) ); ?></span>
					<small><?php echo (int) $c->count; ?> artikel</small>
				</a>
			<?php endforeach; ?>
		</section>
		<?php endif; ?>

		<!-- 4. BANNER AJAKAN -->
		<section class="pt-banner" data-reveal>
			<div>
				<h2>Punya kabar atau topik untuk diangkat?</h2>
				<p>Kirim ide, tip, atau koreksi langsung ke redaksi. Kami baca semuanya.</p>
				<a class="pt-btn pt-btn-primary" href="mailto:thenazala@gmail.com?subject=Info%20untuk%20redaksi">Kirim ke Redaksi <span>&rarr;</span></a>
			</div>
		</section>

		<!-- 5. BERITA TERBARU (carousel + filter topik) -->
		<?php if ( $d['latest'] ) : ?>
		<section class="pt-section">
			<div class="pt-head">
				<h2>Berita Terbaru</h2>
				<?php if ( $d['topics'] ) : ?>
				<nav class="pt-pills" aria-label="Filter topik">
					<a href="<?php echo esc_url( $base ); ?>" class="<?php echo $d['topik'] ? '' : 'on'; ?>">Semua</a>
					<?php foreach ( $d['topics'] as $t ) : ?>
						<a href="<?php echo esc_url( add_query_arg( 'topik', $t->slug, $base ) ); ?>" class="<?php echo $d['topik'] === $t->slug ? 'on' : ''; ?>"><?php echo $e( $t->name ); ?></a>
					<?php endforeach; ?>
				</nav>
				<?php endif; ?>
				<span class="pt-arrows"><button type="button" data-dir="-1" aria-label="Sebelumnya">&larr;</button><button type="button" data-dir="1" aria-label="Berikutnya">&rarr;</button></span>
			</div>
			<div class="pt-track">
				<?php foreach ( $d['latest'] as $p ) { echo mafadev_portal_card( $p ); } // phpcs:ignore ?>
			</div>
		</section>
		<?php endif; ?>

		<!-- 6. FEED + SIDEBAR -->
		<?php if ( $d['more'] || $d['cats'] ) : ?>
		<section class="pt-split">
			<div class="pt-feed">
				<h2>Berita Lainnya</h2>
				<?php foreach ( $d['more'] as $p ) : ?>
					<article class="pt-row" data-reveal>
						<?php if ( has_post_thumbnail( $p ) ) : ?><a class="pt-rthumb" href="<?php echo esc_url( get_permalink( $p ) ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $p, 'thumbnail', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?></a><?php endif; ?>
						<div>
							<?php echo mafadev_portal_meta( $p ); // phpcs:ignore ?>
							<h3><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo $e( get_the_title( $p ) ); ?></a></h3>
							<p><?php echo $e( wp_trim_words( get_the_excerpt( $p ), 18 ) ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<aside class="pt-side">
				<div class="pt-box" data-reveal>
					<div class="pt-box-head"><h3>Terbit Terbaru</h3></div>
					<?php foreach ( array_slice( array_merge( array( $hero ), $d['spot'], $d['latest'] ), 0, 4 ) as $p ) : ?>
						<a class="pt-date" href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<span class="pt-day"><b><?php echo $e( get_the_date( 'd', $p ) ); ?></b><small><?php echo $e( get_the_date( 'M', $p ) ); ?></small></span>
							<span><?php echo $e( get_the_title( $p ) ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
				<div class="pt-box" data-reveal>
					<div class="pt-box-head"><h3>Topik Populer</h3></div>
					<ul class="pt-cats">
						<?php foreach ( $d['cats'] as $c ) : ?>
							<li><a href="<?php echo esc_url( get_category_link( $c ) ); ?>"><?php echo $e( html_entity_decode( $c->name ) ); ?></a><small><?php echo (int) $c->count; ?></small></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</aside>
		</section>
		<?php endif; ?>

	</div>
	<?php endif; ?>
</main>
