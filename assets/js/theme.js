/**
 * Nesavu Weaves – front-end interactions (no dependencies).
 * jQuery is only used, when present, to listen to WooCommerce events.
 */
(function () {
	'use strict';

	var MH = window.MH || { ajaxUrl: '', nonce: '', i18n: {}, wishlist: [] };
	var doc = document;
	var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); };
	var $ = function (sel, ctx) { return (ctx || doc).querySelector(sel); };
	var on = function (el, ev, fn, opts) { if (el) { el.addEventListener(ev, fn, opts || false); } };
	var t = function (key) { return (MH.i18n && MH.i18n[key]) || key; };

	// Cached pages can carry an expired nonce (admin-ajax answers 403 / -1). Fetch a fresh one and retry once.
	function refreshNonce() {
		var body = new FormData();
		body.append('action', 'mh_nonce');
		return fetch(MH.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
			.then(function (r) { return r.json(); })
			.then(function (res) { if (res && res.success && res.data && res.data.nonce) { MH.nonce = res.data.nonce; return true; } return false; })
			.catch(function () { return false; });
	}

	// Sends an admin-ajax request; `build` receives the FormData so the (possibly refreshed) nonce is always used.
	function ajax(action, build, opts) {
		var send = function () {
			var body = new FormData();
			body.append('action', action);
			body.append('nonce', MH.nonce);
			if (build) { build(body); }
			return fetch(MH.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body, signal: opts && opts.signal });
		};
		return send().then(function (r) {
			if (r.status === 403) {
				return refreshNonce().then(function (ok) { return ok ? send() : r; });
			}
			return r;
		}).then(function (r) { return r.json(); });
	}

	function post(action, data) {
		return ajax(action, function (body) {
			Object.keys(data || {}).forEach(function (k) { body.append(k, data[k]); });
		}).then(function (res) {
			// Marketing events (Meta Pixel / GA4) returned by the server – see inc/integrations/tracking.php.
			if (res && res.success && res.data && res.data.track && window.MHTrack) { window.MHTrack.run(res.data.track); }
			return res;
		});
	}

	/* ---------------- Toasts ---------------- */
	function toast(message, link, linkText) {
		var wrap = $('[data-mh-toasts]');
		if (!wrap) { return; }
		var el = doc.createElement('div');
		el.className = 'mh-toast';
		var span = doc.createElement('span');
		span.textContent = message;
		el.appendChild(span);
		if (link) {
			var a = doc.createElement('a');
			a.href = link;
			a.textContent = linkText || '';
			el.appendChild(a);
		}
		wrap.appendChild(el);
		setTimeout(function () { el.style.transition = 'opacity .3s'; el.style.opacity = '0'; }, 3200);
		setTimeout(function () { el.remove(); }, 3600);
	}
	window.mhToast = toast;

	/* ---------------- Count badges ---------------- */
	function setCount(type, count) {
		$$('.mh-count--' + type).forEach(function (b) {
			b.textContent = count;
			b.setAttribute('data-count', count);
			b.hidden = !count;
		});
		$$('.mh-count-text--' + type).forEach(function (b) { b.textContent = count; });
	}

	/* ---------------- Announcement ticker ---------------- */
	$$('[data-mh-ticker]').forEach(function (bar) {
		var items = $$('.mh-ticker__item', bar);
		if (items.length < 2) { return; }
		var index = 0, timer;
		function show(i) {
			items[index].hidden = true; items[index].classList.remove('is-active');
			index = (i + items.length) % items.length;
			items[index].hidden = false; items[index].classList.add('is-active');
		}
		function start() { clearInterval(timer); timer = setInterval(function () { show(index + 1); }, 5000); }
		on($('[data-mh-ticker-prev]', bar), 'click', function () { show(index - 1); start(); });
		on($('[data-mh-ticker-next]', bar), 'click', function () { show(index + 1); start(); });
		start();
	});

	/* ---------------- Sticky header ---------------- */
	var header = $('#mh-header');
	if (header && header.getAttribute('data-sticky') === '1') {
		var ticking = false;
		var check = function () {
			header.classList.toggle('is-stuck', window.scrollY > 90);
			ticking = false;
		};
		on(window, 'scroll', function () { if (!ticking) { window.requestAnimationFrame(check); ticking = true; } }, { passive: true });
		check();
	}

	/* ---------------- Desktop dropdowns (touch + keyboard) ---------------- */
	$$('.mh-nav__item.mh-has-dropdown').forEach(function (item) {
		var link = $('.mh-nav__link', item);
		on(link, 'click', function (e) {
			// On touch devices the first tap opens the panel.
			if (window.matchMedia('(hover: none)').matches && !item.classList.contains('is-open')) {
				e.preventDefault();
				$$('.mh-nav__item.is-open').forEach(function (o) { o.classList.remove('is-open'); });
				item.classList.add('is-open');
				link.setAttribute('aria-expanded', 'true');
			}
		});
		on(item, 'mouseenter', function () { item.classList.remove('is-closed'); link.setAttribute('aria-expanded', 'true'); });
		on(item, 'mouseleave', function () { item.classList.remove('is-open', 'is-closed'); link.setAttribute('aria-expanded', 'false'); });
		$$('.mh-mega a, .mh-dropdown a', item).forEach(function (a) {
			on(a, 'click', function () { item.classList.add('is-closed'); item.classList.remove('is-open'); });
		});
	});
	on(doc, 'click', function (e) {
		if (!e.target.closest('.mh-nav__item')) {
			$$('.mh-nav__item.is-open').forEach(function (o) { o.classList.remove('is-open'); });
		}
	});

	/* ---------------- Overlays (search, drawer, filter sheet) ---------------- */
	var lastFocus = null;
	function openOverlay(id) {
		var el = doc.getElementById('mh-' + id);
		if (!el) { return; }
		lastFocus = doc.activeElement;
		el.hidden = false;
		doc.body.classList.add('mh-lock');
		window.requestAnimationFrame(function () { el.classList.add('is-open'); });
		$$('[data-mh-open="' + id + '"]').forEach(function (b) { b.setAttribute('aria-expanded', 'true'); });
		var focusTarget = $('input[type="search"], input[type="text"], button', el);
		if (focusTarget) { setTimeout(function () { focusTarget.focus(); }, 60); }
		el.dispatchEvent(new CustomEvent('mh:open'));
	}
	function closeOverlay(el) {
		if (!el || el.hidden) { return; }
		el.classList.remove('is-open');
		doc.body.classList.remove('mh-lock');
		$$('[data-mh-open="' + el.id.replace('mh-', '') + '"]').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
		setTimeout(function () { el.hidden = true; }, 300);
		if (lastFocus) { lastFocus.focus(); }
	}
	on(doc, 'click', function (e) {
		var opener = e.target.closest('[data-mh-open]');
		if (opener) { e.preventDefault(); openOverlay(opener.getAttribute('data-mh-open')); return; }
		var closer = e.target.closest('[data-mh-close]');
		if (closer) { e.preventDefault(); closeOverlay(closer.closest('.mh-overlay')); }
	});
	on(doc, 'keydown', function (e) {
		if (e.key === 'Escape') { $$('.mh-overlay.is-open').forEach(closeOverlay); }
		if (e.key === '/' && !e.target.closest('input, textarea, select, [contenteditable]') && doc.getElementById('mh-search')) {
			e.preventDefault(); openOverlay('search');
		}
	});
	// Close drawer when resizing to desktop.
	on(window, 'resize', function () {
		if (window.innerWidth >= 1024) { closeOverlay(doc.getElementById('mh-drawer')); }
		if (window.innerWidth >= 1024) {
			var sheet = doc.getElementById('mh-filters');
			if (sheet && sheet.classList.contains('is-open')) { sheet.classList.remove('is-open'); doc.body.classList.remove('mh-lock'); }
		}
	});

	/* ---------------- Live search ---------------- */
	var search = doc.getElementById('mh-search');
	if (search) {
		var input = $('[data-mh-live-search]', search);
		var results = $('[data-mh-search-results]', search);
		var title = $('[data-mh-search-title]', search);
		var allLink = $('[data-mh-search-all]', search);
		var timer = null, loadedDefault = false, controller = null;
		var run = function (q) {
			if (!results) { return; }
			search.classList.add('is-loading');
			if (controller && controller.abort) { controller.abort(); }
			controller = window.AbortController ? new AbortController() : null;
			ajax('mh_live_search', function (body) { body.append('q', q); }, { signal: controller ? controller.signal : undefined })
				.then(function (res) {
					search.classList.remove('is-loading');
					if (!res || !res.success) { return; }
					results.innerHTML = res.data.html || ('<p class="col-span-full text-on-surface-variant font-body-md">' + t('noResults') + '</p>');
					if (title) { title.textContent = res.data.title || title.getAttribute('data-default'); }
					if (allLink && res.data.url) { allLink.href = res.data.url; allLink.querySelector('span').textContent = res.data.allText; }
				})
				.catch(function () { search.classList.remove('is-loading'); });
		};
		on(search, 'mh:open', function () { if (!loadedDefault) { loadedDefault = true; run(input ? input.value : ''); } });
		on(input, 'input', function () {
			clearTimeout(timer);
			var q = input.value.trim();
			timer = setTimeout(function () { if (q.length === 0 || q.length > 1) { run(q); } }, 260);
		});
	}

	/* ---------------- Accordions (drawer menu, FAQ, filters) ---------------- */
	on(doc, 'click', function (e) {
		var btn = e.target.closest('.mh-accordion-toggle, [data-mh-accordion-toggle]');
		if (!btn) { return; }
		var panel = doc.getElementById(btn.getAttribute('aria-controls'));
		var open = btn.getAttribute('aria-expanded') === 'true';
		var group = btn.closest('[data-mh-accordion-group]');
		if (group && !open) {
			$$('[data-mh-accordion-toggle][aria-expanded="true"]', group).forEach(function (other) {
				other.setAttribute('aria-expanded', 'false');
				var p = doc.getElementById(other.getAttribute('aria-controls'));
				if (p) { p.hidden = true; }
				var item = other.closest('[data-mh-accordion-item]');
				if (item) { item.classList.remove('is-open'); }
			});
		}
		btn.setAttribute('aria-expanded', open ? 'false' : 'true');
		if (panel) { panel.hidden = open; }
		var wrap = btn.closest('[data-mh-accordion-item]');
		if (wrap) { wrap.classList.toggle('is-open', !open); }
	});

	/* Footer columns (mobile) */
	$$('[data-mh-footer-col]').forEach(function (col) {
		var btn = $('.mh-footer-col__toggle', col);
		on(btn, 'click', function () {
			if (window.innerWidth >= 1024) { return; }
			var open = col.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	/* ---------------- Tabs ---------------- */
	$$('[data-mh-tabs]').forEach(function (tabs) {
		var buttons = $$('[data-mh-tab]', tabs);
		buttons.forEach(function (b) {
			on(b, 'click', function (e) {
				e.preventDefault();
				var id = b.getAttribute('data-mh-tab');
				buttons.forEach(function (x) {
					var active = x === b;
					x.classList.toggle('is-active', active);
					x.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				$$('[data-mh-tab-panel]', tabs).forEach(function (p) { p.hidden = p.getAttribute('data-mh-tab-panel') !== id; });
			});
		});
		// Open reviews tab from rating link.
		if (window.location.hash === '#reviews' || window.location.hash.indexOf('#comment') === 0) {
			var rb = $('[data-mh-tab="reviews"]', tabs);
			if (rb) { rb.click(); }
		}
	});
	on(doc, 'click', function (e) {
		var link = e.target.closest('a[href="#reviews"]');
		if (!link) { return; }
		var rb = $('[data-mh-tab="reviews"]');
		if (rb) { rb.click(); }
	});

	/* ---------------- Wishlist ---------------- */
	function markWishlist(ids) {
		$$('[data-mh-wishlist]').forEach(function (btn) {
			var id = parseInt(btn.getAttribute('data-mh-wishlist'), 10);
			var active = ids.indexOf(id) !== -1;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-pressed', active ? 'true' : 'false');
		});
	}
	markWishlist((MH.wishlist || []).map(function (x) { return parseInt(x, 10); }));
	on(doc, 'click', function (e) {
		var btn = e.target.closest('[data-mh-wishlist]');
		if (!btn) { return; }
		e.preventDefault();
		var id = btn.getAttribute('data-mh-wishlist');
		btn.classList.add('is-busy');
		post('mh_wishlist_toggle', { product_id: id }).then(function (res) {
			btn.classList.remove('is-busy');
			if (!res || !res.success) { toast(t('error')); return; }
			MH.wishlist = res.data.ids;
			markWishlist(res.data.ids.map(function (x) { return parseInt(x, 10); }));
			setCount('wishlist', res.data.count);
			var row = btn.closest('[data-mh-wishlist-row]');
			if (row && !res.data.added) {
				row.style.transition = 'opacity .25s'; row.style.opacity = '0';
				setTimeout(function () {
					row.remove();
					if (!$('[data-mh-wishlist-row]')) { window.location.reload(); }
				}, 260);
			}
			toast(res.data.added ? t('wishAdded') : t('wishRemoved'), res.data.added ? res.data.url : '', t('viewWishlist'));
		}).catch(function () { btn.classList.remove('is-busy'); toast(t('error')); });
	});

	/* ---------------- WooCommerce events (jQuery) ---------------- */
	if (window.jQuery) {
		var syncCart = function () {
			var d = $('.mh-cart-data');
			if (d) { setCount('cart', parseInt(d.getAttribute('data-count'), 10) || 0); }
		};
		window.jQuery(doc.body).on('added_to_cart', function () {
			setTimeout(syncCart, 50);
			if (doc.getElementById('mh-cart')) { openOverlay('cart'); } else { toast(t('added'), MH.cartUrl, t('viewBag')); }
		});
		window.jQuery(doc.body).on('wc_fragments_refreshed wc_fragments_loaded updated_wc_div updated_cart_totals removed_from_cart', function () { setTimeout(syncCart, 50); });
	}

	/* ---------------- Mini cart drawer: qty / remove ---------------- */
	function applyFragments(fragments) {
		Object.keys(fragments || {}).forEach(function (sel) {
			$$(sel).forEach(function (el) {
				var tmp = doc.createElement('div');
				tmp.innerHTML = fragments[sel];
				if (tmp.firstElementChild) { el.parentNode.replaceChild(tmp.firstElementChild, el); }
			});
		});
		if (window.jQuery) { window.jQuery(doc.body).trigger('wc_fragments_refreshed'); }
	}
	on(doc, 'click', function (e) {
		var btn = e.target.closest('[data-mh-mc-qty]');
		if (!btn) { return; }
		e.preventDefault();
		var box = btn.closest('.mh-mini-cart');
		if (box) { box.classList.add('is-busy'); }
		post('mh_cart_qty', { key: btn.getAttribute('data-key'), qty: btn.getAttribute('data-mh-mc-qty') }).then(function (res) {
			if (res && res.success) {
				applyFragments(res.data.fragments);
				try { if (window.wc_cart_fragments_params) { sessionStorage.removeItem(window.wc_cart_fragments_params.fragment_name); } } catch (err) {}
				if (window.jQuery && (doc.body.classList.contains('woocommerce-cart') || doc.body.classList.contains('woocommerce-checkout'))) { window.jQuery(doc.body).trigger('wc_update_cart').trigger('update_checkout'); }
			} else {
				if (box) { box.classList.remove('is-busy'); }
				toast((res && res.data && res.data.message) || t('error'));
			}
		}).catch(function () { if (box) { box.classList.remove('is-busy'); } toast(t('error')); });
	});

	/* ---------------- Quantity steppers ---------------- */
	on(doc, 'click', function (e) {
		var btn = e.target.closest('[data-mh-qty]');
		if (!btn) { return; }
		e.preventDefault();
		var wrap = btn.closest('.quantity');
		var field = wrap && $('input.qty', wrap);
		if (!field || field.readOnly) { return; }
		var step = parseFloat(field.step) || 1;
		var min = field.min !== '' ? parseFloat(field.min) : 0;
		var max = field.max !== '' ? parseFloat(field.max) : Infinity;
		var val = parseFloat(field.value) || 0;
		val = btn.getAttribute('data-mh-qty') === 'plus' ? Math.min(max, val + step) : Math.max(min, val - step);
		field.value = val;
		field.dispatchEvent(new Event('input', { bubbles: true }));
		field.dispatchEvent(new Event('change', { bubbles: true }));
		if (window.jQuery) { window.jQuery(field).trigger('change'); }
	});

	/* ---------------- Product gallery + lightbox ---------------- */
	$$('[data-mh-gallery]').forEach(function (gallery) {
		var main = $('[data-mh-gallery-main]', gallery);
		var thumbs = $$('[data-mh-thumb]', gallery);
		var images = thumbs.map(function (th) { return { src: th.getAttribute('data-full'), large: th.getAttribute('data-large'), srcset: th.getAttribute('data-srcset') || '', alt: th.getAttribute('data-alt') || '' }; });
		var current = 0;
		function select(i) {
			if (!images[i] || !main) { return; }
			current = i;
			main.src = images[i].large;
			main.srcset = images[i].srcset;
			main.alt = images[i].alt;
			thumbs.forEach(function (th, n) { th.classList.toggle('is-active', n === i); th.setAttribute('aria-current', n === i ? 'true' : 'false'); });
			$$('[data-mh-gallery-dots] span', gallery).forEach(function (d, n) { d.className = 'w-1.5 h-1.5 rounded-full ' + (n === i ? 'bg-primary' : 'bg-surface/80'); });
		}
		thumbs.forEach(function (th, i) { on(th, 'click', function (e) { e.preventDefault(); select(i); }); });
		on($('[data-mh-gallery-prev]', gallery), 'click', function () { select((current - 1 + images.length) % images.length); });
		on($('[data-mh-gallery-next]', gallery), 'click', function () { select((current + 1) % images.length); });
		gallery.mhSelect = select;
		gallery.mhReset = function () { select(0); };

		// Swipe on mobile.
		var startX = null;
		on(main, 'touchstart', function (e) { startX = e.touches[0].clientX; }, { passive: true });
		on(main, 'touchend', function (e) {
			if (startX === null) { return; }
			var dx = e.changedTouches[0].clientX - startX;
			if (Math.abs(dx) > 40) { select((current + (dx < 0 ? 1 : -1) + images.length) % images.length); }
			startX = null;
		});

		var lb = doc.getElementById('mh-lightbox');
		var lbImg = lb && $('[data-mh-lightbox-img]', lb);
		function lbShow(i) { current = (i + images.length) % images.length; if (lbImg) { lbImg.src = images[current].src; lbImg.alt = images[current].alt; } }
		$$('[data-mh-zoom]', gallery).forEach(function (z) {
			on(z, 'click', function (e) { e.preventDefault(); if (!lb) { return; } lbShow(current); lb.hidden = false; doc.body.classList.add('mh-lock'); requestAnimationFrame(function () { lb.classList.add('is-open'); }); });
		});
		if (lb) {
			on($('[data-mh-lightbox-prev]', lb), 'click', function () { lbShow(current - 1); });
			on($('[data-mh-lightbox-next]', lb), 'click', function () { lbShow(current + 1); });
			on(doc, 'keydown', function (e) {
				if (lb.hidden) { return; }
				if (e.key === 'ArrowLeft') { lbShow(current - 1); }
				if (e.key === 'ArrowRight') { lbShow(current + 1); }
			});
		}

		// Variation image swap.
		if (window.jQuery) {
			var form = $('.variations_form');
			if (form) {
				window.jQuery(form).on('found_variation', function (ev, variation) {
					if (variation && variation.image && variation.image.src && main) {
						main.src = variation.image.full_src || variation.image.src;
						main.srcset = variation.image.srcset || '';
					}
				}).on('reset_image', function () { select(0); });
			}
		}
	});

	/* ---------------- Variation swatches ---------------- */
	$$('.variations_form').forEach(function (form) {
		$$('select[data-mh-swatches]', form).forEach(function (select) {
			var wrap = doc.createElement('div');
			wrap.className = 'mh-swatches flex flex-wrap items-center gap-2.5';
			var label = select.closest('tr') && $('[data-mh-selected-label]', select.closest('tr'));
			var colors = {};
			try { colors = JSON.parse(select.getAttribute('data-mh-colors') || '{}'); } catch (err) { colors = {}; }
			var build = function () {
				wrap.innerHTML = '';
				Array.prototype.forEach.call(select.options, function (opt) {
					if (!opt.value) { return; }
					var b = doc.createElement('button');
					b.type = 'button';
					b.setAttribute('data-value', opt.value);
					b.setAttribute('aria-label', opt.text);
					b.title = opt.text;
					var color = colors[opt.value];
					if (color) {
						b.className = 'mh-swatch mh-swatch--color';
						b.style.setProperty('--sw', color);
					} else {
						b.className = 'mh-swatch mh-swatch--text';
						b.textContent = opt.text;
					}
					if (opt.disabled) { b.classList.add('is-disabled'); }
					if (select.value === opt.value) { b.classList.add('is-active'); }
					on(b, 'click', function () {
						select.value = select.value === opt.value ? '' : opt.value;
						select.dispatchEvent(new Event('change', { bubbles: true }));
						if (window.jQuery) { window.jQuery(select).trigger('change'); }
					});
					wrap.appendChild(b);
				});
				if (label) {
					var sel = select.options[select.selectedIndex];
					label.textContent = sel && sel.value ? sel.text : '';
				}
			};
			select.parentNode.insertBefore(wrap, select);
			select.classList.add('mh-visually-hidden');
			build();
			on(select, 'change', build);
			if (window.jQuery) { window.jQuery(form).on('woocommerce_update_variation_values', build); }
		});
	});

	/* ---------------- Buy now ---------------- */
	on(doc, 'click', function (e) {
		var atc = e.target.closest('.single_add_to_cart_button');
		if (atc) {
			var f = atc.closest('form.cart'), fl = f && $('input[name="mh_buy_now"]', f);
			if (fl) { fl.value = ''; }
		}
		var btn = e.target.closest('[data-mh-buy-now]');
		if (!btn) { return; }
		var form = btn.closest('form.cart');
		if (!form) { return; }
		var flag = $('input[name="mh_buy_now"]', form);
		if (!flag) { flag = doc.createElement('input'); flag.type = 'hidden'; flag.name = 'mh_buy_now'; form.appendChild(flag); }
		flag.value = '1';
	});

	/* ---------------- PIN code checker ---------------- */
	$$('[data-mh-pincode]').forEach(function (box) {
		var form = $('form', box) || box;
		var input = $('input', box);
		var msg = $('[data-mh-pincode-msg]', box);
		on(form, 'submit', function (e) {
			e.preventDefault();
			var code = (input.value || '').replace(/\D/g, '');
			if (code.length !== 6) { msg.hidden = false; msg.className = 'mt-2 font-body-sm text-body-sm text-error flex items-center gap-1'; msg.textContent = t('pincodeError'); return; }
			post('mh_pincode', { pincode: code, product_id: box.getAttribute('data-product') || 0 }).then(function (res) {
				msg.hidden = false;
				var ok = res && res.success;
				msg.className = 'mt-2 font-body-sm text-body-sm flex items-center gap-1 ' + (ok ? 'text-tertiary' : 'text-error');
				msg.textContent = (res && res.data && res.data.message) || t('error');
			});
		});
	});

	/* ---------------- Newsletter ---------------- */
	$$('[data-mh-newsletter]').forEach(function (form) {
		on(form, 'submit', function (e) {
			e.preventDefault();
			var email = $('input[type="email"]', form);
			var hp = $('input[name="website"]', form);
			var msg = form.parentNode.querySelector('.mh-newsletter-msg');
			var btn = $('button', form);
			btn.disabled = true;
			post('mh_newsletter', { email: email.value, website: hp ? hp.value : '' }).then(function (res) {
				btn.disabled = false;
				if (msg) {
					msg.classList.remove('hidden');
					msg.textContent = (res && res.data && res.data.message) || (res && res.success ? t('subscribed') : t('error'));
					msg.classList.toggle('text-error', !(res && res.success));
				}
				if (res && res.success) { form.reset(); }
			}).catch(function () { btn.disabled = false; });
		});
	});

	/* ---------------- Contact form ---------------- */
	$$('[data-mh-contact]').forEach(function (form) {
		on(form, 'submit', function (e) {
			e.preventDefault();
			var btn = $('button[type="submit"]', form);
			var msg = $('[data-mh-contact-msg]', form);
			var data = {};
			new FormData(form).forEach(function (v, k) { data[k] = v; });
			btn.disabled = true;
			post('mh_contact', data).then(function (res) {
				btn.disabled = false;
				msg.hidden = false;
				msg.textContent = (res && res.data && res.data.message) || t('error');
				msg.classList.toggle('text-error', !(res && res.success));
				msg.classList.toggle('text-tertiary', !!(res && res.success));
				if (res && res.success) { form.reset(); }
			}).catch(function () { btn.disabled = false; });
		});
	});

	/* ---------------- Shop filters ---------------- */
	$$('[data-mh-price]').forEach(function (box) {
		var min = $('[data-mh-price-min]', box), max = $('[data-mh-price-max]', box);
		var rmin = $('[data-mh-range-min]', box), rmax = $('[data-mh-range-max]', box);
		var fill = $('[data-mh-range-fill]', box);
		var lo = parseFloat(rmin.min), hi = parseFloat(rmin.max);
		function paint() {
			var a = parseFloat(rmin.value), b = parseFloat(rmax.value);
			if (a > b) { var tmp = a; a = b; b = tmp; }
			if (fill && hi > lo) { fill.style.left = ((a - lo) / (hi - lo) * 100) + '%'; fill.style.right = (100 - (b - lo) / (hi - lo) * 100) + '%'; }
			min.value = Math.round(a); max.value = Math.round(b);
			$$('[data-mh-price-label-min]', box).forEach(function (l) { l.textContent = Math.round(a).toLocaleString('en-IN'); });
			$$('[data-mh-price-label-max]', box).forEach(function (l) { l.textContent = Math.round(b).toLocaleString('en-IN'); });
		}
		[rmin, rmax].forEach(function (r) { on(r, 'input', paint); });
		[min, max].forEach(function (f) { on(f, 'change', function () { rmin.value = min.value; rmax.value = max.value; paint(); }); });
		paint();
	});
	$$('[data-mh-filter-form]').forEach(function (form) {
		on(form, 'change', function (e) {
			var attr = e.target.getAttribute('data-mh-attr');
			if (attr) {
				var values = $$('[data-mh-attr="' + attr + '"]:checked', form).map(function (c) { return c.value; });
				var hidden = $('[data-mh-attr-input="' + attr + '"]', form);
				if (hidden) { hidden.value = values.join(','); }
			}
			if (e.target.name === 'orderby') { return; }
			if (window.innerWidth < 1024) { return; } // Mobile uses the Apply button.
			if (e.target.matches('input[type="checkbox"], input[type="radio"]')) {
				if (form.requestSubmit) { form.requestSubmit(); } else { form.dispatchEvent(new Event('submit', { cancelable: true })); form.submit(); }
			}
		});
		on(form, 'submit', function () {
			// Drop empty fields for clean URLs.
			$$('input, select', form).forEach(function (f) { if (!f.value && f.name) { f.disabled = true; } });
			var r = $('[data-mh-range-min]', form);
			if (r) {
				var min = $('[data-mh-price-min]', form), max = $('[data-mh-price-max]', form);
				if (parseFloat(min.value) <= parseFloat(r.min)) { min.disabled = true; }
				if (parseFloat(max.value) >= parseFloat(r.max)) { max.disabled = true; }
				$$('[data-mh-range-min], [data-mh-range-max]', form).forEach(function (x) { x.disabled = true; });
			}
		});
	});

	/* Product card hover photo: load only on devices with a mouse, on first hover */
	if (window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
		document.addEventListener('mouseover', function (e) {
			var card = e.target.closest ? e.target.closest('.mh-product-card') : null;
			if (!card) { return; }
			var img = card.querySelector('img[data-mh-hover-src]');
			if (img) { img.src = img.getAttribute('data-mh-hover-src'); img.removeAttribute('data-mh-hover-src'); }
		}, { passive: true });
	}

	/* Grid density toggle (3 / 4 columns) */
	var grid = $('[data-mh-grid]');
	if (grid) {
		var saved = null;
		try { saved = window.localStorage.getItem('mh_grid'); } catch (err) { saved = null; }
		var apply = function (cols) {
			grid.setAttribute('data-cols', cols);
			$$('[data-mh-grid-toggle]').forEach(function (b) { b.classList.toggle('is-active', b.getAttribute('data-mh-grid-toggle') === cols); });
		};
		if (saved) { apply(saved); }
		$$('[data-mh-grid-toggle]').forEach(function (b) {
			on(b, 'click', function () {
				var cols = b.getAttribute('data-mh-grid-toggle');
				apply(cols);
				try { window.localStorage.setItem('mh_grid', cols); } catch (err) { /* ignore */ }
			});
		});
	}

	/* ---------------- Share / copy link ---------------- */
	on(doc, 'click', function (e) {
		var btn = e.target.closest('[data-mh-copy]');
		if (!btn) { return; }
		e.preventDefault();
		var url = btn.getAttribute('data-mh-copy') || window.location.href;
		if (navigator.share && btn.hasAttribute('data-mh-native-share')) {
			navigator.share({ title: doc.title, url: url }).catch(function () {});
			return;
		}
		if (navigator.clipboard) { navigator.clipboard.writeText(url).then(function () { toast(t('copied')); }); }
	});

	/* ---------------- Password show/hide ---------------- */
	on(doc, 'click', function (e) {
		var btn = e.target.closest('.mh-pass-toggle');
		if (!btn) { return; }
		var input = btn.parentNode.querySelector('input');
		if (!input) { return; }
		var show = input.type === 'password';
		input.type = show ? 'text' : 'password';
		btn.classList.toggle('is-on', show);
	});

	/* ---------------- Smooth in-page scroll ---------------- */
	on(doc, 'click', function (e) {
		var a = e.target.closest('a[data-mh-scroll]');
		if (!a) { return; }
		var el = doc.querySelector(a.getAttribute('href'));
		if (!el) { return; }
		e.preventDefault();
		el.scrollIntoView({ behavior: 'smooth', block: 'start' });
		var f = el.querySelector('input:not([type=hidden])');
		if (f) { setTimeout(function () { f.focus({ preventScroll: true }); }, 500); }
	});

	/* ---------------- Table of contents (policy pages) ---------------- */
	var toc = $('[data-mh-toc]');
	if (toc && 'IntersectionObserver' in window) {
		var links = $$('a[href^="#"]', toc);
		var map = {};
		links.forEach(function (a) { var target = doc.getElementById(a.getAttribute('href').slice(1)); if (target) { map[target.id] = a; } });
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (en) {
				if (en.isIntersecting && map[en.target.id]) {
					links.forEach(function (l) { l.classList.remove('is-active'); });
					map[en.target.id].classList.add('is-active');
				}
			});
		}, { rootMargin: '-20% 0px -70% 0px' });
		Object.keys(map).forEach(function (id) { io.observe(doc.getElementById(id)); });
	}

	/* ---------------- FAQ search / category filter ---------------- */
	$$('[data-mh-faq]').forEach(function (faq) {
		var input = $('[data-mh-faq-search]', faq);
		var items = $$('[data-mh-accordion-item]', faq);
		var groups = $$('[data-mh-faq-group]', faq);
		var filterBtns = $$('[data-mh-faq-filter]', faq);
		var activeGroup = 'all';
		function apply() {
			var q = input ? input.value.trim().toLowerCase() : '';
			items.forEach(function (it) {
				var g = it.closest('[data-mh-faq-group]');
				var groupOk = activeGroup === 'all' || (g && g.getAttribute('data-mh-faq-group') === activeGroup);
				var textOk = !q || it.textContent.toLowerCase().indexOf(q) !== -1;
				it.hidden = !(groupOk && textOk);
			});
			groups.forEach(function (g) { g.hidden = !$$('[data-mh-accordion-item]', g).some(function (it) { return !it.hidden; }); });
			var empty = $('[data-mh-faq-empty]', faq);
			if (empty) { empty.classList.toggle('hidden', groups.some(function (g) { return !g.hidden; })); }
		}
		on(input, 'input', apply);
		$$('[data-mh-faq-chip]', faq).forEach(function (c) {
			on(c, 'click', function () {
				if (!input) { return; }
				input.value = c.getAttribute('data-mh-faq-chip');
				activeGroup = 'all';
				filterBtns.forEach(function (x) { x.classList.toggle('is-active', x.getAttribute('data-mh-faq-filter') === 'all'); });
				apply();
				var first = $$('[data-mh-accordion-item]', faq).filter(function (it) { return !it.hidden; })[0];
				if (first) { first.open = true; first.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
			});
		});
		var searchForm = input && input.closest('form');
		on(searchForm, 'submit', function (e) { e.preventDefault(); apply(); });
		filterBtns.forEach(function (b) {
			on(b, 'click', function (e) {
				e.preventDefault();
				activeGroup = b.getAttribute('data-mh-faq-filter');
				filterBtns.forEach(function (x) { x.classList.toggle('is-active', x === b); });
				apply();
			});
		});
	});
	/* ---------------- Product page sticky buy bar ---------------- */
	(function () {
		var bar = $('[data-mh-buybar]');
		var form = $('.mh-single form.cart');
		if (!bar || !form) { return; }
		var mainBtn = $('.single_add_to_cart_button', form);
		var nav = $('.mh-bottom-nav');
		function place() { bar.style.bottom = (nav && nav.offsetParent !== null ? nav.offsetHeight : 0) + 'px'; }
		place();
		on(window, 'resize', place);
		if ('IntersectionObserver' in window && mainBtn) {
			new IntersectionObserver(function (entries) {
				var show = !entries[0].isIntersecting && entries[0].boundingClientRect.top < 0;
				bar.classList.toggle('translate-y-full', !show);
				bar.setAttribute('aria-hidden', show ? 'false' : 'true');
			}).observe(mainBtn);
		}
		function go(btn) {
			if (!btn || btn.disabled || btn.classList.contains('disabled')) {
				form.scrollIntoView({ behavior: 'smooth', block: 'center' });
				return;
			}
			btn.click();
		}
		on($('[data-mh-buybar-add]', bar), 'click', function () { go(mainBtn); });
		on($('[data-mh-buybar-buy]', bar), 'click', function () { go($('[data-mh-buy-now]', form)); });
	})();
	/* ---------------- My Account order search ---------------- */
	$$('[data-mh-order-filter]').forEach(function (input) {
		on(input, 'input', function () {
			var q = input.value.trim().toLowerCase();
			var cards = $$('[data-mh-order-search]');
			var shown = 0;
			cards.forEach(function (c) {
				var ok = !q || c.getAttribute('data-mh-order-search').indexOf(q.replace(/^#/, '')) !== -1;
				c.hidden = !ok;
				if (ok) { shown++; }
			});
			var empty = $('[data-mh-order-empty]');
			if (empty) { empty.classList.toggle('hidden', shown > 0); }
		});
	});
})();
