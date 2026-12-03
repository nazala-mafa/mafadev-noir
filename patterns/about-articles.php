<?php
/**
 * Title: Portfolio: Artikel Terbaru
 * Slug: mafadev-noir/about-articles
 * Categories: mafadev-portfolio
 */
?>
<!-- wp:group {"tagName":"section","className":"ab-section ab-articles-section","layout":{"type":"default"}} -->
<section id="artikel" class="wp-block-group ab-section ab-articles-section"><!-- wp:group {"className":"ab-head","layout":{"type":"default"}} -->
<div class="wp-block-group ab-head"><!-- wp:heading -->
<h2 class="wp-block-heading">Artikel Terbaru</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"ab-all"} -->
<p class="ab-all"><a href="/berita/">Semua artikel →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","sticky":"ignore","inherit":false},"className":"ab-latest"} -->
<div class="wp-block-query ab-latest"><!-- wp:post-template {"className":"ab-articles"} -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"medium_large","className":"ab-thumb"} /-->

<!-- wp:group {"className":"ab-meta","layout":{"type":"default"}} -->
<div class="wp-block-group ab-meta"><!-- wp:post-terms {"term":"category"} /-->

<!-- wp:post-date {"format":"j M Y"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->

<!-- wp:post-excerpt {"moreText":"Baca artikel →","excerptLength":22} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
