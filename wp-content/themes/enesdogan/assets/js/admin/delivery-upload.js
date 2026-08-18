/**
 * Delivery photo uploader (wp-admin) — plain fetch(), no <form>.
 *
 * The upload UI intentionally isn't a <form>: it renders inside a meta box,
 * which sits inside WordPress's own #post edit form, and forms can't nest.
 */
( function () {
	'use strict';

	var root = document.getElementById( 'enesdogan-delivery-uploader' );
	if ( ! root || typeof enesdoganDeliveryUpload === 'undefined' ) {
		return;
	}

	var fileInput = document.getElementById( 'enesdogan-delivery-files' );
	var button = document.getElementById( 'enesdogan-delivery-upload-btn' );
	var status = document.getElementById( 'enesdogan-delivery-upload-status' );
	var nonceInput = root.querySelector( 'input[name="enesdogan_delivery_nonce"]' );

	button.addEventListener( 'click', function () {
		if ( ! fileInput.files || 0 === fileInput.files.length ) {
			return;
		}

		var formData = new FormData();
		formData.append( 'action', enesdoganDeliveryUpload.action );
		formData.append( 'post_id', root.dataset.postId );
		formData.append( 'enesdogan_delivery_nonce', nonceInput.value );

		Array.prototype.forEach.call( fileInput.files, function ( file ) {
			formData.append( 'delivery_files[]', file );
		} );

		button.disabled = true;
		status.textContent = enesdoganDeliveryUpload.uploading;

		fetch( enesdoganDeliveryUpload.url, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		} )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( 'Upload failed' );
				}
				status.textContent = enesdoganDeliveryUpload.done;
				window.location.reload();
			} )
			.catch( function () {
				status.textContent = enesdoganDeliveryUpload.error;
				button.disabled = false;
			} );
	} );
} )();
