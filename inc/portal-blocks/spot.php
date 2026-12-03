<?php
/**
 * Blok portal: sorotan.
 *
 * @var array $d Data dari mafadev_portal_data().
 */
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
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
