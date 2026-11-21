<?php
/**
 * Title: About Me (Portfolio)
 * Slug: mafadev-noir/about-me
 * Inserter: no
 */

$projects = array(
	array( 'POS Bengkel Kendaraan', 'Sistem Point of Sales dengan sistem pemesanan, absensi, dan laporan custom.', 'https://pos-bengkel.mafadev.com', array( 'Laravel', 'Inertia', 'React TS', 'Shadcn', 'MySQL', 'Docker' ) ),
	array( 'Geopark Jogja (Revamp)', 'Portal informasi Biro Pemprov DIY: showcase bentang alam Daerah Istimewa Yogyakarta.', 'https://geoparkjogja.jogjaprov.go.id', array( 'Laravel', 'NextJS', 'Shadcn', 'MySQL', 'Docker' ) ),
	array( 'Amanah: HR Internal', 'Aplikasi Human Resource internal perusahaan.', '', array( 'Laravel', 'VueJS', 'Bootstrap', 'Docker' ) ),
	array( 'TAP: Tonjoo Admin Panel', 'CMS / boilerplate yang menjadi fondasi berbagai proyek di Tonjoo.', '', array( 'Laravel', 'ReactJS', 'Inertia', 'Shadcn', 'Docker' ) ),
	array( 'Voila by Dompet Dhuafa', 'Sistem manajemen event dan edukasi nirlaba.', '', array( 'Laravel', 'InertiaJS', 'ReactJS', 'NextJS', 'Redux' ) ),
	array( 'Web Career Asuransi Astra', 'Sistem manajemen recruitment pekerja. Inisiasi hingga finishing proyek.', '', array( 'Laravel', 'ReactJS', 'NextJS', 'PostgreSQL' ) ),
	array( 'Bacabakat', 'Self assessment untuk membaca potensi dan kelemahan pengguna.', 'https://bacabakat.com/page', array( 'Codeigniter 3', 'MySQL' ) ),
	array( 'Sistem Informasi Pekerjaan', 'Manajemen approval proyek berbasis mobile web app.', 'https://sisteminformasipekerjaan.com/', array( 'Codeigniter 4', 'SCSS', 'MySQL' ) ),
	array( 'CopyHack', 'Generator copywriting produk by digipreneurindonesia.com.', 'https://copyhack.id/login', array( 'Codeigniter 4' ) ),
	array( 'PMIS Rendah Karbon Bali', 'Sistem manajemen terpadu untuk inisiatif pembangunan rendah karbon di Bali.', '', array( 'TAP', 'Laravel' ) ),
);
$experience = array(
	array( 'MakruvaDigital', '2025 - Sekarang' ),
	array( 'Tonjoo', '2023 - 2025' ),
	array( 'Laporanku', '2021 - 2023' ),
);
$skills = array(
	'Frontend'        => array( 'HTML', 'CSS', 'SASS', 'Bootstrap', 'TailwindCSS', 'Ant Design', 'ShadcnUI', 'JavaScript', 'jQuery', 'ReactJS', 'NextJS', 'React Native', 'VueJS' ),
	'Backend'         => array( 'NodeJS', 'ExpressJS', 'PHP', 'Codeigniter 3 & 4', 'Laravel', 'Python' ),
	'Mobile'          => array( 'Kotlin', 'Android Studio', 'React Native' ),
	'Tools & DevOps'  => array( 'Git', 'GitHub', 'GitLab', 'Docker', 'Docker Compose', 'Supabase', 'Figma', 'Trello', 'Slack', 'VSCode' ),
);
$latest   = get_posts( array( 'numberposts' => 6, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) );
$blog_url = mafadev_portal_url();
$e = 'esc_html';
?>
<div class="ab">

	<!-- HERO -->
	<section class="ab-hero" id="beranda">
		<div class="ab-topbar"><span>Fullstack Software Engineer</span><span class="ab-avail">Terbuka untuk proyek <i>✦</i></span></div>
		<div class="ab-watermark" aria-hidden="true">PORTFOLIO</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="ab-photo"><?php the_post_thumbnail( 'large' ); ?></div>
		<?php endif; ?>
		<div class="ab-hero-grid">
			<div class="ab-intro">
				<p class="ab-hello">Halo, saya</p>
				<h1 class="ab-name">Nazala<br>Maslikhan<br>Mafa</h1>
				<p class="ab-role">Fullstack Software Engineer</p>
				<p class="ab-bio">Saya membangun aplikasi web dan mobile yang rapi, cepat, dan mudah dirawat. Terbiasa berpikir kritis dan memecahkan masalah dari sisi frontend sampai backend.</p>
				<p class="ab-loc"><i class="ab-dot"></i> Yogyakarta, Indonesia</p>
			</div>
			<ul class="ab-stats">
				<li><b>5+</b><span>Tahun<br>pengalaman</span></li>
				<li><b>10+</b><span>Proyek<br>dikerjakan</span></li>
				<li><b>3</b><span>Perusahaan<br>software</span></li>
			</ul>
		</div>
	</section>

	<!-- PROYEK -->
	<section class="ab-section" id="proyek">
		<div class="ab-head"><h2>Proyek Pilihan</h2><span class="ab-line"></span><span class="ab-count"><?php echo count( $projects ); ?> proyek</span></div>
		<div class="ab-projects">
			<?php foreach ( $projects as $i => $p ) : ?>
				<article class="ab-project">
					<div class="ab-pnum"><?php echo str_pad( $i + 1, 2, '0', STR_PAD_LEFT ); ?></div>
					<h3><?php echo $e( $p[0] ); ?></h3>
					<p><?php echo $e( $p[1] ); ?></p>
					<div class="ab-chips"><?php foreach ( $p[3] as $t ) { echo '<span>' . $e( $t ) . '</span>'; } ?></div>
					<?php if ( $p[2] ) : ?><a class="ab-link" href="<?php echo esc_url( $p[2] ); ?>" target="_blank" rel="noopener">Lihat proyek <span>&rarr;</span></a><?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- PENGALAMAN, SKILLS, TENTANG -->
	<section class="ab-cols" id="keahlian">
		<div class="ab-col">
			<h2>Pengalaman &amp; Skills</h2>
			<h4 class="ab-sub">Pengalaman</h4>
			<ul class="ab-exp">
				<?php foreach ( $experience as $x ) : ?>
					<li><div><b><?php echo $e( $x[0] ); ?></b><small>Fullstack Software Engineer</small></div><em><?php echo $e( $x[1] ); ?></em></li>
				<?php endforeach; ?>
			</ul>
			<?php foreach ( $skills as $group => $items ) : ?>
				<h4 class="ab-sub"><?php echo $e( $group ); ?></h4>
				<div class="ab-chips ab-chips-lg"><?php foreach ( $items as $s ) { echo '<span>' . $e( $s ) . '</span>'; } ?></div>
			<?php endforeach; ?>
		</div>
		<div class="ab-col ab-quote">
			<span class="ab-qmark">&ldquo;</span>
			<p class="ab-qtext">Pengembang FullStack dengan keahlian di berbagai teknologi frontend dan backend modern. Terampil dalam Critical Thinking dan Problem Solving, serta membangun dan merawat aplikasi berkualitas tinggi.</p>
			<p class="ab-qsign">Nazala Maslikhan Mafa</p>
			<p class="ab-qfoot">Mari bangun sesuatu yang hebat bersama.</p>
		</div>
	</section>

	<!-- ARTIKEL TERBARU -->
	<?php if ( $latest ) : ?>
	<section class="ab-section ab-articles-section" id="artikel">
		<div class="ab-head"><h2>Artikel Terbaru</h2><span class="ab-line"></span><?php if ( $blog_url ) : ?><a class="ab-all" href="<?php echo esc_url( $blog_url ); ?>">Semua artikel <span>&rarr;</span></a><?php endif; ?></div>
		<div class="ab-articles">
			<?php foreach ( $latest as $post_item ) :
				$cats = get_the_category( $post_item->ID );
				$url  = get_permalink( $post_item );
				?>
				<article class="ab-article">
					<?php if ( has_post_thumbnail( $post_item ) ) : ?>
						<a class="ab-thumb" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php echo get_the_post_thumbnail( $post_item, 'medium_large', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<div class="ab-meta"><?php if ( $cats ) { echo '<span>' . $e( $cats[0]->name ) . '</span>'; } ?><time datetime="<?php echo esc_attr( get_the_date( 'c', $post_item ) ); ?>"><?php echo $e( get_the_date( 'j M Y', $post_item ) ); ?></time></div>
					<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo $e( get_the_title( $post_item ) ); ?></a></h3>
					<p><?php echo $e( wp_trim_words( get_the_excerpt( $post_item ), 22 ) ); ?></p>
					<a class="ab-link" href="<?php echo esc_url( $url ); ?>">Baca artikel <span>&rarr;</span></a>
				</article>
			<?php endforeach; ?>
		</div>
	</section>
	<?php endif; ?>

	<!-- KONTAK -->
	<section class="ab-contact" id="kontak">
		<div>
			<h2>Mari Bekerja <span class="text-highlight">Bersama</span></h2>
			<p>Punya proyek menarik? Saya siap membantu mewujudkannya.</p>
			<div class="ab-cta">
				<a class="ab-btn ab-btn-primary" href="mailto:thenazala@gmail.com">Kirim Email &rarr;</a>
				<a class="ab-btn" href="https://www.linkedin.com/in/nazala-maslikhan-mafa/" target="_blank" rel="noopener">LinkedIn</a>
			</div>
		</div>
		<ul class="ab-rows">
			<li><i>✉</i><a href="mailto:thenazala@gmail.com">thenazala@gmail.com</a></li>
			<li><i>☎</i><a href="tel:089653466566">089653466566</a></li>
			<li><i>in</i><a href="https://www.linkedin.com/in/nazala-maslikhan-mafa/" target="_blank" rel="noopener">nazala-maslikhan-mafa</a></li>
			<li><i>gh</i><a href="https://github.com/nazala-mafa" target="_blank" rel="noopener">nazala-mafa</a></li>
			<li><i>⌖</i><span>Yogyakarta, Indonesia</span></li>
		</ul>
	</section>
</div>
