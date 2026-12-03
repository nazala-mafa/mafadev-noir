// Animasi muncul saat scroll untuk halaman /about-me (IntersectionObserver).
(function () {
	var root = document.querySelector('.ab');
	if (!root) return;
	var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (reduce || !('IntersectionObserver' in window)) return;

	// [selector, jeda antar elemen (detik) dalam satu induk]
	var groups = [
		['.ab-topbar, .ab-watermark, .ab-photo', 0.08],
		['.ab-intro > *', 0.1],
		['.ab-stat', 0.12],
		['.ab-head > *', 0.1],
		['.ab-project', 0.08],
		['.ab-articles > li', 0.08],
		['.ab-col', 0.12],
		['.ab-exp-item', 0.07],
		['.ab-contact-intro > *', 0.08],
		['.ab-rows li', 0.08]
	];

	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (en) {
			if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
		});
	}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

	groups.forEach(function (g) {
		var seen = new Map();
		root.querySelectorAll(g[0]).forEach(function (el) {
			var parent = el.parentElement;
			var i = seen.get(parent) || 0;
			seen.set(parent, i + 1);
			// di grid proyek, urutan mengulang per baris (3 kolom) agar jeda tidak terlalu panjang
			if (el.classList.contains('ab-project') || el.classList.contains('wp-block-post')) i = i % 3;
			el.style.setProperty('--d', (i * g[1]).toFixed(2) + 's');
			el.classList.add('ab-reveal');
			io.observe(el);
		});
	});
})();
