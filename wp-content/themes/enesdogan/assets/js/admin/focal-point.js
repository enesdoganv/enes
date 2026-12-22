/**
 * Focal point picker.
 *
 * Click or drag on the photograph to mark what must stay in frame; the two
 * previews show the result at the widest desktop banner and on a phone, which
 * are the two crops that disagree most. The value is written to a hidden
 * compat field, and a `change` event hands it to the media modal's own save.
 */
( function ( $ ) {
	'use strict';

	/*
	 * The two extremes the site actually renders: a full-width 600px banner on
	 * a wide desktop, and the 60vh hero on a phone. Anything in between falls
	 * between these two previews.
	 */
	var DESKTOP_RATIO = 1920 / 600;
	var MOBILE_RATIO = 375 / 487;

	function clamp( value ) {
		return Math.max( 0, Math.min( 100, Math.round( value ) ) );
	}

	function init( root ) {
		if ( root.dataset.focalReady ) {
			return;
		}
		root.dataset.focalReady = '1';

		var stage = root.querySelector( '.enesdogan-focal__stage' );
		var dot = root.querySelector( '.enesdogan-focal__dot' );
		var input = root.querySelector( '.enesdogan-focal__input' );
		var reset = root.querySelector( '.enesdogan-focal__reset' );
		var previews = root.querySelectorAll( '.enesdogan-focal__preview img' );

		if ( ! stage || ! dot || ! input ) {
			return;
		}

		var parsed = input.value.split( /[\s,]+/ );
		var x = parsed.length === 2 ? clamp( parseFloat( parsed[ 0 ] ) ) : 50;
		var y = parsed.length === 2 ? clamp( parseFloat( parsed[ 1 ] ) ) : 50;
		var dragging = false;

		function paint() {
			dot.style.left = x + '%';
			dot.style.top = y + '%';

			Array.prototype.forEach.call( previews, function ( img ) {
				img.style.objectPosition = x + '% ' + y + '%';
			} );
		}

		function commit() {
			input.value = x + ' ' + y;
			$( input ).trigger( 'change' );
		}

		function pointFrom( event ) {
			var rect = stage.getBoundingClientRect();

			if ( ! rect.width || ! rect.height ) {
				return;
			}

			x = clamp( ( ( event.clientX - rect.left ) / rect.width ) * 100 );
			y = clamp( ( ( event.clientY - rect.top ) / rect.height ) * 100 );
			paint();
		}

		stage.addEventListener( 'pointerdown', function ( event ) {
			event.preventDefault();
			dragging = true;

			if ( stage.setPointerCapture ) {
				stage.setPointerCapture( event.pointerId );
			}

			pointFrom( event );
		} );

		stage.addEventListener( 'pointermove', function ( event ) {
			if ( dragging ) {
				pointFrom( event );
			}
		} );

		stage.addEventListener( 'pointerup', function () {
			if ( dragging ) {
				dragging = false;
				commit();
			}
		} );

		stage.addEventListener( 'pointercancel', function () {
			dragging = false;
		} );

		// Arrow keys nudge the point, for anyone not using a mouse.
		stage.addEventListener( 'keydown', function ( event ) {
			var step = event.shiftKey ? 10 : 2;
			var moved = true;

			switch ( event.key ) {
				case 'ArrowLeft':
					x = clamp( x - step );
					break;
				case 'ArrowRight':
					x = clamp( x + step );
					break;
				case 'ArrowUp':
					y = clamp( y - step );
					break;
				case 'ArrowDown':
					y = clamp( y + step );
					break;
				default:
					moved = false;
			}

			if ( moved ) {
				event.preventDefault();
				paint();
				commit();
			}
		} );

		if ( reset ) {
			reset.addEventListener( 'click', function () {
				x = 50;
				y = 50;
				paint();
				// Empty, not "50 50": the image goes back to being untouched.
				input.value = '';
				$( input ).trigger( 'change' );
			} );
		}

		stage.style.setProperty( '--focal-desktop-ratio', String( DESKTOP_RATIO ) );
		stage.style.setProperty( '--focal-mobile-ratio', String( MOBILE_RATIO ) );

		paint();
	}

	function scan() {
		var nodes = document.querySelectorAll( '[data-enesdogan-focal]' );

		Array.prototype.forEach.call( nodes, init );
	}

	$( document ).ready( scan );

	// The media modal renders its details panel long after page load, and
	// again on every selection change.
	if ( window.MutationObserver ) {
		new window.MutationObserver( scan ).observe( document.body, {
			childList: true,
			subtree: true,
		} );
	}
}( window.jQuery ) );
