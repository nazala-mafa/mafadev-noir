<?php
/**
 * Blok portal: berita terbaru.
 *
 * @var array $d Data dari mafadev_portal_data().
 */
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
<div class="pt-wrap">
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
</div>
