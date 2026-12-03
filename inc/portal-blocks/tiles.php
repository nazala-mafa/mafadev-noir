<?php
/**
 * Blok portal: kategori.
 *
 * @var array $d Data dari mafadev_portal_data().
 */
$hero = $d['hero'];
$base = mafadev_portal_url();
$e    = 'esc_html';
?>
<div class="pt-wrap">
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
</div>
