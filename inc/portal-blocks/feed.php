<?php
/**
 * Blok portal: feed dan sidebar.
 *
 * @var array $d Data dari mafadev_portal_data().
 */
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
<div class="pt-wrap">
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
