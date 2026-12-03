<?php
/**
 * Mafadev Noir: child theme dari Twenty Twenty-Five. Implementasi docs/design.md.
 *
 * @package Mafadev_Noir
 * @author  Naz <https://mafadev.com>
 * @license GPL-2.0-or-later
 * Gelap = default (aksen merah); terang = pilihan pengunjung.
 */

// Portal berita (page template "Portal Berita") dan helper page template.
require_once get_stylesheet_directory() . '/inc/portal.php';
require_once get_stylesheet_directory() . '/inc/portal-blocks.php';

const MAFADEV_FONTS = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap';

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mafadev-fonts', MAFADEV_FONTS, array(), null );
	wp_enqueue_style(
		'mafadev-noir',
		get_stylesheet_uri(),
		array( 'mafadev-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
} );

// CSS khusus halaman /about-me.
add_action( 'wp_enqueue_scripts', function () {
	if ( function_exists( 'mafadev_is_page_template' ) && mafadev_is_page_template( 'portfolio' ) ) {
		wp_enqueue_style(
			'mafadev-about',
			get_stylesheet_directory_uri() . '/assets/about.css',
			array( 'mafadev-noir' ),
			filemtime( get_stylesheet_directory() . '/assets/about.css' )
		);
		wp_enqueue_script(
			'mafadev-about',
			get_stylesheet_directory_uri() . '/assets/about.js',
			array(),
			filemtime( get_stylesheet_directory() . '/assets/about.js' ),
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);
	}
}, 20 );

add_action( 'after_setup_theme', function () {
	// about.css hanya menyasar class .ab-*, aman dimuat di editor.
	add_editor_style( array( MAFADEV_FONTS, 'style.css', 'assets/about.css', 'assets/portal.css' ) );
} );

// Terapkan mode tersimpan sebelum render (tanpa pilihan = gelap).
add_action( 'wp_head', function () {
	echo "<script>try{var m=localStorage.getItem('mafadev-mode');if(m==='light'||m==='dark')document.documentElement.dataset.theme=m;}catch(e){}</script>\n";
}, 1 );

add_action( 'init', function () {
	register_block_pattern_category( 'mafadev-portfolio', array( 'label' => 'Mafadev Portfolio' ) );
	register_block_pattern_category( 'mafadev-portal', array( 'label' => 'Mafadev Portal' ) );
	register_block_style( 'core/group', array( 'name' => 'card', 'label' => 'Kartu' ) );
	register_block_style( 'core/group', array( 'name' => 'card-featured', 'label' => 'Kartu Sorotan (merah)' ) );
	register_block_style( 'core/group', array( 'name' => 'hero-glow', 'label' => 'Hero Glow' ) );
} );

// Tombol ganti mode ada di parts/header.html (hanya navbar atas).

add_action( 'wp_footer', function () {
	?>
	<script>
	(function () {
		var root = document.documentElement;
		var isDark = function () { return root.dataset.theme !== 'light'; };
		var sync = function () {
			document.querySelectorAll('.mafadev-mode-toggle').forEach(function (b) {
				b.innerHTML = isDark() ? '&#9728;' : '&#9790;';
			});
		};
		// Klik di luar sidebar (area gelap) menutup menu mobile.
		document.addEventListener('click', function (e) {
			var open = document.querySelector('.wp-block-navigation__responsive-container.is-menu-open');
			if (!open || open.contains(e.target) || e.target.closest('.wp-block-navigation__responsive-container-open')) return;
			var close = open.querySelector('.wp-block-navigation__responsive-container-close');
			if (close) close.click();
		});
		document.addEventListener('click', function (e) {
			var b = e.target.closest('.mafadev-mode-toggle');
			if (!b) return;
			var next = isDark() ? 'light' : 'dark';
			root.dataset.theme = next;
			try { localStorage.setItem('mafadev-mode', next); } catch (err) {}
			sync();
		});
		sync();
	})();
	</script>
	<?php
} );

