/**
 * Client delivery page: "select all" + bulk download.
 *
 * "Download selected" submits a real form to the server, which streams back
 * a ZIP of just the selected originals — one file, one download, one
 * browser prompt. An earlier version fired one download per photo instead;
 * that worked on desktop but mobile browsers show a native confirmation for
 * every single triggered download, so a 10-photo selection meant 10 prompts
 * and only the first one actually went through.
 */
( function () {
	'use strict';

	var grid = document.querySelector( '.delivery__grid' );
	if ( ! grid ) {
		return;
	}

	/*
	 * Masonry: the grid has 4px rows and each photo spans as many rows as its
	 * height needs, so photos keep their own shape while the order set in
	 * wp-admin still reads left to right.
	 */
	var photos = grid.querySelectorAll( '.delivery__photo' );

	function layout() {
		var gap = parseFloat( getComputedStyle( photos[0] || grid ).marginBottom ) || 0;
		photos.forEach( function ( photo ) {
			var img = photo.querySelector( 'img' );
			// The width/height attributes are the real preview size; a lazy-load
			// placeholder would report its own natural size instead.
			var w = parseFloat( img.getAttribute( 'width' ) ) || img.naturalWidth;
			var h = parseFloat( img.getAttribute( 'height' ) ) || img.naturalHeight;
			if ( ! w || ! h ) {
				return;
			}
			var height = photo.clientWidth * h / w;
			photo.style.gridRowEnd = 'span ' + Math.ceil( ( height + gap ) / 4 );
		} );
	}

	layout();
	window.addEventListener( 'resize', layout );
	photos.forEach( function ( photo ) {
		var img = photo.querySelector( 'img' );
		img.addEventListener( 'load', layout );
	} );

	var selectAllBtn = document.querySelector( '[data-delivery-select-all]' );
	var downloadBtn = document.querySelector( '[data-delivery-download-selected]' );
	var zipForm = document.getElementById( 'enesdogan-delivery-zip-form' );
	var checkboxes = grid.querySelectorAll( '[data-delivery-file]' );

	function checkedBoxes() {
		return Array.prototype.filter.call( checkboxes, function ( box ) {
			return box.checked;
		} );
	}

	function updateDownloadButton() {
		var count = checkedBoxes().length;
		downloadBtn.disabled = 0 === count;
		downloadBtn.textContent = count > 1
			? ( downloadBtn.dataset.labelMany || downloadBtn.textContent )
			: ( downloadBtn.dataset.labelOne || downloadBtn.textContent );
	}

	checkboxes.forEach( function ( box ) {
		box.addEventListener( 'change', updateDownloadButton );
	} );

	if ( selectAllBtn ) {
		selectAllBtn.addEventListener( 'click', function () {
			var allChecked = Array.prototype.every.call( checkboxes, function ( box ) {
				return box.checked;
			} );
			checkboxes.forEach( function ( box ) {
				box.checked = ! allChecked;
			} );
			selectAllBtn.textContent = allChecked
				? selectAllBtn.dataset.labelSelect || 'Tout sélectionner'
				: 'Tout désélectionner';
			updateDownloadButton();
		} );
	}

	if ( zipForm ) {
		zipForm.addEventListener( 'submit', function ( event ) {
			var selected = checkedBoxes();

			// A single photo: skip the ZIP round-trip entirely and hand back
			// the original file directly, same as the per-photo link does.
			if ( 1 === selected.length ) {
				event.preventDefault();
				var link = document.createElement( 'a' );
				link.href = zipForm.dataset.originalsUrl + encodeURIComponent( selected[ 0 ].value );
				link.download = '';
				document.body.appendChild( link );
				link.click();
				document.body.removeChild( link );
				return;
			}

			var files = selected.map( function ( box ) {
				return box.value;
			} );

			// Bigger selections become one button per batch: each download then
			// starts from the client's own tap, which mobile browsers require.
			if ( files.length > ZIP_MAX ) {
				event.preventDefault();
				showBatches( files );
				return;
			}

			setFormFiles( files );
		} );
	}

	/*
	 * Must match ENESDOGAN_DELIVERY_ZIP_MAX in inc/delivery.php. The server
	 * builds each ZIP on a disk capped at 12 MB/s, and a 50-photo ZIP took
	 * long enough to be cut off with an error.
	 */
	var ZIP_MAX = 20;
	var isEn = 0 === ( document.documentElement.lang || '' ).toLowerCase().indexOf( 'en' );

	function setFormFiles( files ) {
		zipForm.querySelectorAll( 'input[name="files[]"]' ).forEach( function ( input ) {
			input.remove();
		} );

		files.forEach( function ( file ) {
			var input = document.createElement( 'input' );
			input.type = 'hidden';
			input.name = 'files[]';
			input.value = file;
			zipForm.appendChild( input );
		} );
	}

	function showBatches( files ) {
		var old = zipForm.querySelector( '.delivery__batches' );
		if ( old ) {
			old.remove();
		}

		var box = document.createElement( 'div' );
		box.className = 'delivery__batches';

		var note = document.createElement( 'p' );
		note.className = 'delivery__download-note';
		note.textContent = isEn
			? 'Your selection is downloaded in ZIP files of ' + ZIP_MAX + ' photos. Tap each one:'
			: 'Votre sélection se télécharge en fichiers ZIP de ' + ZIP_MAX + ' photos. Touchez chacun :';
		box.appendChild( note );

		for ( var start = 0; start < files.length; start += ZIP_MAX ) {
			var batch = files.slice( start, start + ZIP_MAX );
			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'btn btn--outline';
			btn.textContent = 'ZIP ' + ( start / ZIP_MAX + 1 ) + ' (' + ( start + 1 ) + '–' + ( start + batch.length ) + ')';
			btn.addEventListener( 'click', ( function ( batchFiles ) {
				return function () {
					setFormFiles( batchFiles );
					zipForm.submit();
				};
			} )( batch ) );
			box.appendChild( btn );
		}

		zipForm.appendChild( box );
	}

	var copyBtn = document.querySelector( '[data-delivery-copy]' );
	if ( copyBtn && navigator.clipboard ) {
		var copyLabel = copyBtn.querySelector( '.delivery__coupon-copy-label' );
		var defaultLabel = copyLabel ? copyLabel.textContent : '';

		copyBtn.addEventListener( 'click', function () {
			navigator.clipboard.writeText( copyBtn.dataset.deliveryCopy ).then( function () {
				if ( copyLabel ) {
					copyLabel.textContent = copyBtn.dataset.copied || 'Copié !';
					window.setTimeout( function () {
						copyLabel.textContent = defaultLabel;
					}, 2000 );
				}
			} );
		} );
	}
} )();
