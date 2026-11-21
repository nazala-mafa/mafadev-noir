<?php
/**
 * Portal berita di halaman /berita/ (Page WordPress + templates/portal-berita.html (page template "Portal Berita") + patterns/portal-berita.php).
 *
 * Konfigurasi utama:
 *  - MAFADEV_PORTAL_TAGS     : tag "gerbang". Hanya artikel bertag ini yang tampil di portal.
 *  - MAFADEV_PORTAL_HEADLINE : tag untuk menentukan artikel utama (hero).
 *  - MAFADEV_PORTAL_FALLBACK : true = bila belum ada artikel bertag portal, tampilkan artikel terbaru
 *                              (berguna saat pengembangan; set false di produksi).
 * Penyaringan topik tambahan lewat parameter URL: /berita/?topik=slug-tag
 */

const MAFADEV_PORTAL_TAGS     = array( 'berita' );
const MAFADEV_PORTAL_HEADLINE = 'headline';
const MAFADEV_PORTAL_FALLBACK = true;

/** True bila halaman saat ini memakai page template bernama (dipilih di editor halaman). */
function mafadev_is_page_template( string $name ): bool {
	return is_page() && get_page_template_slug() === $name;
}

/** URL halaman yang memakai page template "Portal Berita" (tidak bergantung slug). */
function mafadev_portal_url(): string {
	static $url = null;
	if ( null === $url ) {
		$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => 1, 'meta_key' => '_wp_page_template', 'meta_value' => 'portal-berita', 'no_found_rows' => true ) );
		$url   = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	}
	return $url;
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! mafadev_is_page_template( 'portal-berita' ) ) {
		return;
	}
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	wp_enqueue_style( 'mafadev-portal', $uri . '/assets/portal.css', array( 'mafadev-noir' ), filemtime( $dir . '/assets/portal.css' ) );
	wp_enqueue_script( 'mafadev-portal', $uri . '/assets/portal.js', array(), filemtime( $dir . '/assets/portal.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}, 20 );

/** Kumpulkan seluruh data yang dibutuhkan tampilan (satu query utama). */
function mafadev_portal_data(): array {
	$topik = isset( $_GET['topik'] ) ? sanitize_title( wp_unslash( $_GET['topik'] ) ) : '';
	$args  = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 19,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'tax_query'           => array(
			'relation' => 'AND',
			array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => MAFADEV_PORTAL_TAGS, 'operator' => 'IN' ),
		),
	);
	if ( $topik ) {
		$args['tax_query'][] = array( 'taxonomy' => 'post_tag', 'field' => 'slug', 'terms' => $topik );
	}
	$posts    = get_posts( $args );
	$fallback = false;
	if ( ! $posts && MAFADEV_PORTAL_FALLBACK && ! $topik ) {
		unset( $args['tax_query'] );
		$posts    = get_posts( $args );
		$fallback = true;
	}

	// Artikel utama: yang bertag "headline", jika tidak ada ambil yang terbaru.
	$hero = null;
	foreach ( $posts as $i => $p ) {
		if ( has_tag( MAFADEV_PORTAL_HEADLINE, $p ) ) {
			$hero = $p;
			unset( $posts[ $i ] );
			break;
		}
	}
	if ( ! $hero && $posts ) {
		$hero = array_shift( $posts );
	}
	$posts = array_values( $posts );

	// Topik (tag) yang dipakai artikel portal, untuk filter pil.
	$exclude   = array_merge( MAFADEV_PORTAL_TAGS, array( MAFADEV_PORTAL_HEADLINE ) );
	$topics    = array();
	$topic_ids = array();
	foreach ( array_merge( $hero ? array( $hero ) : array(), $posts ) as $p ) {
		foreach ( (array) get_the_tags( $p->ID ) as $t ) {
			if ( $t && ! in_array( $t->slug, $exclude, true ) ) {
				$topic_ids[ $t->term_id ] = $t;
			}
		}
	}
	$topics = array_values( $topic_ids );

	$cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'number' => 9, 'exclude' => array( 1 ), 'hide_empty' => true ) );

	return array(
		'hero'     => $hero,
		'spot'     => array_slice( $posts, 0, 3 ),
		'latest'   => array_slice( $posts, 3, 6 ),
		'more'     => array_slice( $posts, 9, 9 ),
		'topics'   => $topics,
		'topik'    => $topik,
		'cats'     => $cats,
		'fallback' => $fallback,
	);
}

function mafadev_portal_meta( WP_Post $p ): string {
	$cats  = get_the_category( $p->ID );
	$words = str_word_count( wp_strip_all_tags( $p->post_content ) );
	$min   = max( 1, (int) ceil( $words / 200 ) );
	$out   = '';
	if ( $cats ) {
		$out .= '<span class="pt-cat">' . esc_html( $cats[0]->name ) . '</span>';
	}
	$out .= '<span>' . esc_html( get_the_date( 'j M Y', $p ) ) . '</span><span>' . $min . ' menit baca</span>';
	return '<div class="pt-meta">' . $out . '</div>';
}

function mafadev_portal_card( WP_Post $p ): string {
	$url = get_permalink( $p );
	$img = has_post_thumbnail( $p ) ? '<a class="pt-thumb" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( $p, 'medium_large', array( 'loading' => 'lazy' ) ) . '</a>' : '';
	return '<article class="pt-card" data-reveal>' . $img . '<div class="pt-body">' . mafadev_portal_meta( $p )
		. '<h3><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>'
		. '<p>' . esc_html( wp_trim_words( get_the_excerpt( $p ), 20 ) ) . '</p></div></article>';
}
