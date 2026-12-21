/* UF/IFAS FNP - small page helpers */
document.addEventListener('DOMContentLoaded', function () {
	'use strict';
	document.querySelectorAll('[data-current-year]').forEach(function (el) { el.textContent = new Date().getFullYear(); });

	// Email sign-up forms: check the address; until an email service is connected (action="")
	// just show the thank-you message.
	document.querySelectorAll('.signup-form').forEach(function (form) {
		var input = form.querySelector('input[type=email]'), err = form.querySelector('.signup-error'), ok = form.querySelector('.signup-thanks');
		form.addEventListener('submit', function (e) {
			var valid = input.value && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value.trim());
			err.hidden = !!valid;
			if (!valid) { e.preventDefault(); input.focus(); return; }
			if (form.getAttribute('action')) return;
			e.preventDefault();
			form.querySelector('.signup-row').hidden = true;
			ok.hidden = false;
		});
	});

	// "Like" hearts - remembered in this browser only
	var KEY = 'fnp-likes', likes = {};
	try { likes = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) {}
	document.querySelectorAll('.like-btn').forEach(function (btn) {
		var id = btn.getAttribute('data-like');
		var paint = function () { var on = !!likes[id]; btn.classList.toggle('is-liked', on); btn.setAttribute('aria-pressed', on); };
		paint();
		btn.addEventListener('click', function () {
			likes[id] = !likes[id];
			try { localStorage.setItem(KEY, JSON.stringify(likes)); } catch (e) {}
			paint();
		});
	});
});
