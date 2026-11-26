/* Nesavu Supplier Import – admin page. */
( function () {
	'use strict';
	if ( typeof NWS === 'undefined' ) {
		return;
	}
	var $ = function ( s, el ) { return ( el || document ).querySelector( s ); };
	var $$ = function ( s, el ) { return Array.prototype.slice.call( ( el || document ).querySelectorAll( s ) ); };

	function post( data ) {
		var fd = data instanceof FormData ? data : new FormData();
		if ( ! ( data instanceof FormData ) ) {
			Object.keys( data ).forEach( function ( k ) {
				var v = data[ k ];
				if ( Array.isArray( v ) ) {
					v.forEach( function ( x ) { fd.append( k + '[]', x ); } );
				} else {
					fd.append( k, v );
				}
			} );
		}
		fd.append( 'nonce', NWS.nonce );
		return fetch( NWS.ajax, { method: 'POST', body: fd, credentials: 'same-origin' } )
			.then( function ( r ) {
				return r.text().then( function ( t ) {
					try {
						return JSON.parse( t );
					} catch ( e ) {
						// Show what the server said instead of a vague "Network error".
						var plain = t.replace( /<[^>]+>/g, ' ' ).replace( /\s+/g, ' ' ).trim().slice( 0, 180 );
						return { success: false, data: { message: 'Server error ' + r.status + ( plain ? ': ' + plain : '' ) } };
					}
				} );
			} )
			.catch( function () { return { success: false, data: { message: 'Network error (website not reachable)' } }; } );
	}

	/* ---------------- Step 1: upload ---------------- */
	var form = $( '#nws-upload-form' );
	if ( form ) {
		var input = $( '#nws-files' );
		var drop = $( '#nws-drop' );
		var batch = $( '#nws-batch' );
		var next = $( '#nws-next' );
		var thumbs = $( '#nws-thumbs' );
		var prog = $( '.nws-progress' );
		var queue = [];
		var busy = false;
		var done = 0;
		var total = 0;

		function addFiles( list ) {
			Array.prototype.forEach.call( list, function ( f ) {
				if ( /^image\//.test( f.type ) || /\.zip$/i.test( f.name ) ) {
					queue.push( f );
					total++;
				}
			} );
			run();
		}
		function run() {
			if ( busy ) { return; }
			var f = queue.shift();
			if ( ! f ) {
				next.disabled = ! batch.value;
				$( '.nws-progress-text' ).textContent = done + ' / ' + total + ' ✓';
				return;
			}
			busy = true;
			next.disabled = true;
			prog.hidden = false;
			$( '.nws-progress-text' ).textContent = 'Uploading ' + ( done + 1 ) + ' / ' + total + '…';
			var fd = new FormData();
			fd.append( 'action', 'nws_upload' );
			fd.append( 'batch', batch.value );
			fd.append( 'file', f );
			post( fd ).then( function ( r ) {
				busy = false;
				done++;
				$( '.nws-bar span' ).style.width = Math.round( 100 * done / total ) + '%';
				if ( r && r.data && r.data.batch ) {
					batch.value = r.data.batch;
				}
				if ( r && r.success && /^image\//.test( f.type ) ) {
					var img = document.createElement( 'img' );
					img.src = URL.createObjectURL( f );
					thumbs.appendChild( img );
				} else if ( r && r.success ) {
					var z = document.createElement( 'span' );
					z.className = 'nws-zip';
					z.textContent = 'ZIP ✓ ' + r.data.count + ' photos';
					thumbs.appendChild( z );
				} else {
					var e = document.createElement( 'span' );
					e.className = 'nws-err';
					e.textContent = f.name + ': ' + ( r && r.data && r.data.message ? r.data.message : 'failed' );
					thumbs.appendChild( e );
				}
				run();
			} );
		}
		input.addEventListener( 'change', function () { addFiles( input.files ); input.value = ''; } );
		[ 'dragenter', 'dragover' ].forEach( function ( ev ) {
			drop.addEventListener( ev, function ( e ) { e.preventDefault(); drop.classList.add( 'is-over' ); } );
		} );
		[ 'dragleave', 'drop' ].forEach( function ( ev ) {
			drop.addEventListener( ev, function ( e ) { e.preventDefault(); drop.classList.remove( 'is-over' ); } );
		} );
		drop.addEventListener( 'drop', function ( e ) { addFiles( e.dataTransfer.files ); } );
		form.addEventListener( 'submit', function ( e ) {
			if ( busy || ! batch.value ) { e.preventDefault(); }
		} );
	}

	/* ---------------- Scan existing products ---------------- */
	var scan = $( '#nws-scan' );
	if ( scan ) {
		scan.addEventListener( 'click', function () {
			var total = parseInt( scan.dataset.total, 10 ) || 1;
			var status = $( '.nws-scan-status' );
			scan.disabled = true;
			( function step() {
				post( { action: 'nws_scan' } ).then( function ( r ) {
					if ( ! r.success ) { status.textContent = ' Error – try again.'; scan.disabled = false; return; }
					var left = r.data.left;
					status.textContent = ' ' + Math.round( 100 * ( total - left ) / total ) + '%';
					if ( left > 0 ) { step(); } else { status.textContent = ' ✓ Done'; }
				} );
			} )();
		} );
	}

	/* ---------------- Step 2: preview & create ---------------- */
	var cf = $( '#nws-create-form' );
	if ( ! cf ) { return; }
	var items = $$( '.nws-item', cf );
	var baseTitle = $( '#nws-title' );
	var cost = $( '#nws-cost' );
	var price = $( '#nws-price' );
	var margin = $( '#nws-margin' );

	function calc( c ) {
		c = parseFloat( c ) || 0;
		if ( c <= 0 ) { return ''; }
		var v = parseFloat( margin.dataset.value ) || 0;
		var p = margin.dataset.type === 'percent' ? c * ( 1 + v / 100 ) : c + v;
		p = Math.ceil( p + ( parseFloat( margin.dataset.ship ) || 0 ) );
		if ( margin.dataset.round === '9' ) { p = Math.ceil( p / 10 ) * 10 - 1; }
		if ( margin.dataset.round === '99' ) { p = Math.ceil( p / 100 ) * 100 - 1; }
		return p;
	}
	cost.addEventListener( 'input', function () { price.value = calc( cost.value ); } );

	items.forEach( function ( it ) {
		var t = $( '.nws-t', it );
		t.addEventListener( 'input', function () { it.dataset.edited = '1'; } );
		$( '.nws-inc', it ).addEventListener( 'change', function ( e ) {
			it.classList.toggle( 'is-off', ! e.target.checked );
		} );
		$( '.nws-join', it ).addEventListener( 'click', function () {
			it.dataset.joined = '1';
			it.classList.add( 'is-joined' );
			$( '.nws-joined', it ).hidden = false;
			$( '.nws-join', it ).hidden = true;
			$( '.nws-inc', it ).checked = true;
			it.classList.remove( 'is-off' );
		} );
		$( '.nws-unjoin', it ).addEventListener( 'click', function () {
			delete it.dataset.joined;
			it.classList.remove( 'is-joined' );
			$( '.nws-joined', it ).hidden = true;
			$( '.nws-join', it ).hidden = false;
		} );
	} );
	baseTitle.addEventListener( 'input', function () {
		items.forEach( function ( it ) {
			if ( it.dataset.edited ) { return; }
			var c = it.dataset.colour;
			$( '.nws-t', it ).value = baseTitle.value.trim() + ( c ? ' – ' + c : '' );
		} );
	} );

	cf.addEventListener( 'submit', function ( e ) {
		e.preventDefault();
		var groups = [];
		items.forEach( function ( it ) {
			if ( ! $( '.nws-inc', it ).checked ) { return; }
			var i = parseInt( it.dataset.i, 10 );
			if ( it.dataset.joined && groups.length ) {
				groups[ groups.length - 1 ].images.push( i );
				return;
			}
			groups.push( { images: [ i ], title: $( '.nws-t', it ).value.trim(), code: $( '.nws-code', it ).value.trim() } );
		} );
		var status = $( '.nws-create-status' );
		if ( ! groups.length ) { status.textContent = 'Tick at least one saree.'; return; }
		if ( ! price.value || parseInt( price.value, 10 ) <= 0 ) { status.textContent = 'Please enter the website price.'; price.focus(); return; }
		if ( ! window.confirm( 'Create ' + groups.length + ' product(s) at ₹' + price.value + ' each?' ) ) { return; }

		var btn = $( '#nws-create' );
		btn.disabled = true;
		var results = $( '.nws-results' );
		results.hidden = false;
		results.innerHTML = '<h2>Results</h2><ul></ul>';
		var ul = $( 'ul', results );
		var common = {
			action: 'nws_create',
			batch: cf.dataset.batch,
			price: price.value,
			cost: cost.value,
			category: $( '#nws-cat' ).value,
			features: $( '#nws-features' ).value,
			status: ( $( 'input[name="status"]:checked', cf ) || {} ).value || 'publish'
		};
		var made = 0;
		function finish( failed ) {
			if ( failed.length ) {
				// Keep the photos on the server so the failed ones can be retried.
				status.innerHTML = '✓ ' + made + ' created, ✗ ' + failed.length + ' failed. ';
				var retry = document.createElement( 'button' );
				retry.type = 'button';
				retry.className = 'button button-primary';
				retry.textContent = 'Retry ' + failed.length + ' failed';
				retry.addEventListener( 'click', function () { retry.remove(); run( failed ); } );
				status.appendChild( retry );
				return;
			}
			post( { action: 'nws_finish', batch: cf.dataset.batch } );
			status.innerHTML = '✓ ' + made + ' product(s) created. <a class="button" href="' + NWS.page + '">Import another album</a>';
			$$( '.nws-common, .nws-grid', cf ).forEach( function ( el ) { el.style.opacity = 0.4; el.style.pointerEvents = 'none'; } );
		}
		function run( list ) {
			var n = 0;
			var failed = [];
			( function one( attempt ) {
				var g = list[ n ];
				if ( ! g ) { finish( failed ); return; }
				status.textContent = 'Creating ' + ( n + 1 ) + ' / ' + list.length + ( attempt ? ' (retrying)…' : '…' );
				var data = Object.assign( {}, common, { title: g.title, code: g.code, images: g.images } );
				post( data ).then( function ( r ) {
					if ( ! r.success && ! attempt ) {
						setTimeout( function () { one( 1 ); }, 1500 ); // try once more by itself
						return;
					}
					var li = document.createElement( 'li' );
					if ( r.success && r.data.skipped ) {
						li.innerHTML = '⏭ Skipped – already on website: <a target="_blank" href="' + r.data.edit + '"></a>';
						li.querySelector( 'a' ).textContent = r.data.title;
					} else if ( r.success ) {
						made++;
						li.innerHTML = ( r.data.thumb ? '<img src="' + r.data.thumb + '" alt="">' : '' ) + '✓ <a target="_blank" href="' + r.data.view + '"></a> · <a target="_blank" href="' + r.data.edit + '">edit</a>';
						li.querySelectorAll( 'a' )[ 0 ].textContent = r.data.title;
					} else {
						failed.push( g );
						li.className = 'nws-err';
						li.textContent = '✗ ' + g.title + ': ' + ( r.data && r.data.message ? r.data.message : 'failed' );
					}
					ul.appendChild( li );
					n++;
					one( 0 );
				} );
			} )( 0 );
		}
		run( groups );
	} );
} )();
