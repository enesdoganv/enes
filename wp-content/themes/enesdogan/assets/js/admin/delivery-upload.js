/**
 * Delivery photo uploader (wp-admin) — plain fetch(), no <form>.
 *
 * The upload UI intentionally isn't a <form>: it renders inside a meta box,
 * which sits inside WordPress's own #post edit form, and forms can't nest.
 *
 * Each photo goes up on its own, as the raw request body, one after the
 * other. The host's firewall rejects multipart/form-data POSTs outright
 * (403 since 2026-10-22), and sending everything in one request also used to
 * fail past a handful of photos. A failed photo is retried once; whatever
 * still fails is listed by name so only those need re-sending.
 */
( function () {
	'use strict';

	var root = document.getElementById( 'enesdogan-delivery-uploader' );
	if ( ! root || typeof enesdoganDeliveryUpload === 'undefined' ) {
		return;
	}

	var config = enesdoganDeliveryUpload;
	var fileInput = document.getElementById( 'enesdogan-delivery-files' );
	var button = document.getElementById( 'enesdogan-delivery-upload-btn' );
	var status = document.getElementById( 'enesdogan-delivery-upload-status' );
	var nonceInput = root.querySelector( 'input[name="enesdogan_delivery_nonce"]' );
	var busy = false;

	function format( template, a, b ) {
		return template.replace( '%1$d', a ).replace( '%2$d', b );
	}

	function sendOne( file ) {
		var query = new URLSearchParams( {
			action: config.action,
			post_id: root.dataset.postId,
			nonce: nonceInput.value,
			name: file.name,
		} );

		return fetch( config.url + '?' + query.toString(), {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/octet-stream' },
			body: file,
		} ).then( function ( response ) {
			return response.json().catch( function () {
				return {};
			} ).then( function ( json ) {
				if ( ! response.ok || ! json.success ) {
					throw new Error( 'Upload failed' );
				}
			} );
		} );
	}

	// Leaving mid-upload would silently drop the remaining photos.
	window.addEventListener( 'beforeunload', function ( event ) {
		if ( busy ) {
			event.preventDefault();
			event.returnValue = '';
		}
	} );

	button.addEventListener( 'click', function () {
		if ( busy || ! fileInput.files || 0 === fileInput.files.length ) {
			return;
		}

		var files = Array.prototype.slice.call( fileInput.files );
		var failed = [];
		var sent = 0;

		busy = true;
		button.disabled = true;

		function next( index ) {
			if ( index >= files.length ) {
				busy = false;

				if ( 0 === failed.length ) {
					status.textContent = config.done;
					window.location.reload();
					return;
				}

				button.disabled = false;
				status.textContent = ( sent > 0 ? format( config.partial, sent, files.length ) + ' ' : config.error + ' ' )
					+ config.failed + ' ' + failed.join( ', ' );
				return;
			}

			status.textContent = format( config.progress, index + 1, files.length );

			sendOne( files[ index ] )
				.catch( function () {
					return sendOne( files[ index ] );
				} )
				.then( function () {
					sent++;
				}, function () {
					failed.push( files[ index ].name );
				} )
				.then( function () {
					next( index + 1 );
				} );
		}

		next( 0 );
	} );
} )();
