<?php
/**
 * Blok dinamis portal berita: satu blok per section, dirender PHP.
 * Banner ajakan memakai blok bawaan (lihat patterns/portal-berita.php).
 */

const MAFADEV_PORTAL_BLOCKS = array(
	'hero'   => 'Portal: Berita Utama',
	'spot'   => 'Portal: Sorotan',
	'tiles'  => 'Portal: Kategori',
	'latest' => 'Portal: Berita Terbaru',
	'feed'   => 'Portal: Berita Lainnya dan Sidebar',
);

function mafadev_portal_render( string $name ): string {
	static $d = null;
	if ( null === $d ) {
		$d = mafadev_portal_data();
	}
	// Tanpa artikel, hanya blok hero yang tampil (berisi pesan kosong).
	if ( ! $d['hero'] && 'hero' !== $name ) {
		return '';
	}
	ob_start();
	require __DIR__ . '/portal-blocks/' . $name . '.php';
	$html = trim( ob_get_clean() );
	return $html ? '<div ' . get_block_wrapper_attributes( array( 'class' => 'pt' ) ) . '>' . $html . '</div>' : '';
}

add_action( 'init', function () {
	$file = get_stylesheet_directory() . '/assets/portal-editor.js';
	wp_register_script(
		'mafadev-portal-editor',
		get_stylesheet_directory_uri() . '/assets/portal-editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render' ),
		filemtime( $file ),
		true
	);
	wp_add_inline_script( 'mafadev-portal-editor', 'window.mafadevPortalBlocks=' . wp_json_encode( MAFADEV_PORTAL_BLOCKS ) . ';', 'before' );

	foreach ( MAFADEV_PORTAL_BLOCKS as $name => $title ) {
		register_block_type( 'mafadev/portal-' . $name, array(
			'api_version'           => 3,
			'title'                 => $title,
			'category'              => 'theme',
			'supports'              => array( 'html' => false, 'multiple' => false ),
			'editor_script_handles' => array( 'mafadev-portal-editor' ),
			'render_callback'       => static function () use ( $name ) {
				return mafadev_portal_render( $name );
			},
		) );
	}
} );
