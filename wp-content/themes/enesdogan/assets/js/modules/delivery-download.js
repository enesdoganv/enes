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

			zipForm.querySelectorAll( 'input[name="files[]"]' ).forEach( function ( input ) {
				input.remove();
			} );

			selected.forEach( function ( box ) {
				var input = document.createElement( 'input' );
				input.type = 'hidden';
				input.name = 'files[]';
				input.value = box.value;
				zipForm.appendChild( input );
			} );
		} );
	}

	var copyBtn = document.querySelector( '[data-delivery-copy]' );
	if ( copyBtn && navigator.clipboard ) {
		var copyLabel = copyBtn.querySelector( '.delivery__coupon-copy-label' );
		var defaultLabel = copyLabel ? copyLabel.textContent : '';

		copyBtn.addEventListener( 'click', function () {
			navigator.clipboard.writeText( copyBtn.dataset.deliveryCopy ).then( function () {
				if ( copyLabel ) {
					copyLabel.textContent = 'Copié !';
					window.setTimeout( function () {
						copyLabel.textContent = defaultLabel;
					}, 2000 );
				}
			} );
		} );
	}
} )();
