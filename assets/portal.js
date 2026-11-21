// Portal berita: carousel (tombol panah) dan animasi muncul saat scroll.
(function () {
	var track = document.querySelector('.pt-track');
	document.querySelectorAll('.pt-arrows button').forEach(function (b) {
		b.addEventListener('click', function () {
			if (!track) return;
			var card = track.querySelector('.pt-card');
			var step = card ? card.getBoundingClientRect().width + 16 : 320;
			track.scrollBy({ left: step * Number(b.dataset.dir), behavior: 'smooth' });
		});
	});

	var items = document.querySelectorAll('[data-reveal]');
	if (!items.length || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
	var io = new IntersectionObserver(function (es) {
		es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
	}, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
	items.forEach(function (el, i) {
		el.style.setProperty('--d', ((i % 4) * 0.07).toFixed(2) + 's');
		el.classList.add('pt-reveal');
		io.observe(el);
	});
})();
