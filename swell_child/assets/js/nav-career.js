(function () {
	'use strict';

	var header = document.querySelector('.l-header--career');
	if (!header) {
		return;
	}

	var toggle = header.querySelector('.nav-career__toggle');
	var nav = header.querySelector('.nav-career');
	var overlay = header.querySelector('.nav-career__overlay');
	var links = nav ? nav.querySelectorAll('a[href]') : [];

	if (!toggle || !nav) {
		return;
	}

	function openNav() {
		nav.classList.add('is-open');
		toggle.setAttribute('aria-expanded', 'true');
		toggle.setAttribute('aria-label', 'メニューを閉じる');
		document.body.classList.add('is-nav-career-open');
	}

	function closeNav() {
		nav.classList.remove('is-open');
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'メニューを開く');
		document.body.classList.remove('is-nav-career-open');
	}

	function isOpen() {
		return nav.classList.contains('is-open');
	}

	toggle.addEventListener('click', function () {
		if (isOpen()) {
			closeNav();
		} else {
			openNav();
		}
	});

	if (overlay) {
		overlay.addEventListener('click', closeNav);
	}

	links.forEach(function (link) {
		link.addEventListener('click', closeNav);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && isOpen()) {
			closeNav();
		}
	});

	window.addEventListener('resize', function () {
		if (window.innerWidth > 767 && isOpen()) {
			closeNav();
		}
	});
})();
