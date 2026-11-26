/* Nesavu Weaves – "One weave, many colours" switcher. */
( function () {
	function init( root ) {
		if ( root.dataset.nwReady ) { return; }
		root.dataset.nwReady = '1';
		var dataEl = root.querySelector( '[data-nw-colours-data]' );
		var items;
		try { items = JSON.parse( dataEl.textContent ); } catch ( e ) { return; }
		var img = root.querySelector( '[data-nw-img]' );
		var colour = root.querySelector( '[data-nw-colour]' );
		var price = root.querySelector( '[data-nw-price]' );
		var link = root.querySelector( '[data-nw-link]' );
		var wa = root.querySelector( '[data-nw-wa]' );
		var swatches = Array.prototype.slice.call( root.querySelectorAll( '[data-nw-swatch]' ) );
		var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function tintFrom( btn ) {
			var c = btn.style.getPropertyValue( '--nw-sw' );
			if ( c ) { root.style.setProperty( '--nw-tint', c ); }
		}

		function show( i, focus ) {
			var it = items[ i ];
			if ( ! it ) { return; }
			swatches.forEach( function ( b, j ) {
				b.setAttribute( 'aria-checked', j === i ? 'true' : 'false' );
				b.tabIndex = j === i ? 0 : -1;
			} );
			if ( focus ) { swatches[ i ].focus(); }
			tintFrom( swatches[ i ] );
			colour.textContent = it.colour;
			price.innerHTML = it.price;
			if ( link ) { link.href = it.url; }
			if ( wa ) { wa.href = it.wa; }
			var swap = function () {
				img.srcset = it.srcset || '';
				img.src = it.img;
				img.alt = it.name;
				img.classList.remove( 'is-swapping' );
			};
			if ( reduce ) { swap(); return; }
			var pre = new Image();
			pre.onload = pre.onerror = function () {
				img.classList.add( 'is-swapping' );
				setTimeout( swap, 180 );
			};
			pre.src = it.img;
		}

		swatches.forEach( function ( b, i ) {
			b.tabIndex = i === 0 ? 0 : -1;
			b.addEventListener( 'click', function () { show( i ); } );
			b.addEventListener( 'keydown', function ( e ) {
				var n = swatches.length, k = e.key;
				if ( k === 'ArrowRight' || k === 'ArrowDown' ) { e.preventDefault(); show( ( i + 1 ) % n, true ); }
				if ( k === 'ArrowLeft' || k === 'ArrowUp' ) { e.preventDefault(); show( ( i - 1 + n ) % n, true ); }
			} );
		} );
		if ( swatches[ 0 ] ) { tintFrom( swatches[ 0 ] ); }
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-nw-colours]' ), init );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
	// Elementor editor re-renders widgets (Elementor fires this as a jQuery event).
	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', function () {
			if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
				window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', boot );
			}
		} );
	}
} )();

/* Try the Look + Feel the Drape. */
( function () {
	function look( root ) {
		if ( root.dataset.nwReady ) { return; }
		root.dataset.nwReady = '1';
		var cards = Array.prototype.slice.call( root.querySelectorAll( '[data-nw-look-card]' ) );
		var name = root.querySelector( '[data-nw-look-name]' );
		var note = root.querySelector( '[data-nw-look-note]' );
		var link = root.querySelector( '[data-nw-look-link]' );
		function pick( card ) {
			cards.forEach( function ( c ) {
				var on = c === card;
				c.classList.toggle( 'is-active', on );
				c.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
			} );
			name.textContent = card.dataset.name || '';
			note.textContent = card.dataset.note || '';
			if ( link && card.dataset.link ) { link.href = card.dataset.link; }
		}
		// Mobile: start the swipe row on the highlighted look.
		var line = root.querySelector( '.nw-look__line' );
		var active = root.querySelector( '.nw-look__card.is-active' );
		function centre() {
			if ( line && active && line.scrollWidth > line.clientWidth ) {
				var l = line.getBoundingClientRect(), a = active.getBoundingClientRect();
				line.scrollLeft += ( a.left - l.left ) - ( l.width - a.width ) / 2;
			}
		}
		centre();
		window.addEventListener( 'load', centre );
		cards.forEach( function ( c ) {
			c.addEventListener( 'click', function () { pick( c ); } );
			c.addEventListener( 'mouseenter', function () { if ( window.matchMedia( '(hover: hover)' ).matches ) { pick( c ); } } );
		} );
	}
	function drape( root ) {
		if ( root.dataset.nwReady ) { return; }
		root.dataset.nwReady = '1';
		var items = Array.prototype.slice.call( root.querySelectorAll( '[data-nw-drape-item]' ) );
		var imgs = Array.prototype.slice.call( root.querySelectorAll( '[data-nw-drape-img]' ) );
		items.forEach( function ( b, i ) {
			b.addEventListener( 'click', function () {
				items.forEach( function ( x, j ) { x.classList.toggle( 'is-active', i === j ); x.setAttribute( 'aria-pressed', i === j ? 'true' : 'false' ); } );
				imgs.forEach( function ( x, j ) { x.classList.toggle( 'is-active', i === j ); } );
			} );
		} );
	}
	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '[data-nw-look]' ), look );
		Array.prototype.forEach.call( document.querySelectorAll( '[data-nw-drape]' ), drape );
	}
	if ( document.readyState === 'loading' ) { document.addEventListener( 'DOMContentLoaded', boot ); } else { boot(); }
	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', function () {
			if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
				window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', boot );
			}
		} );
	}
} )();
