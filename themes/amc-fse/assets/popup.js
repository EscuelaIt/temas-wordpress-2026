(function () {
	'use strict';

	var overlay = document.getElementById('amc-popup-overlay');
	var closeButton = document.getElementById('amc-popup-close');

	if (!overlay || !closeButton) {
		return;
	}

	var delaySeconds = parseInt(overlay.getAttribute('data-delay') || '0', 10);
	if (Number.isNaN(delaySeconds) || delaySeconds < 0) {
		delaySeconds = 0;
	}

	window.setTimeout(function () {
		overlay.classList.add('is-visible');
	}, delaySeconds * 1000);

	closeButton.addEventListener('click', function () {
		overlay.classList.remove('is-visible');
	});
})();
