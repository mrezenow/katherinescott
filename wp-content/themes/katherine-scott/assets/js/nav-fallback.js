/**
 * Mobile menu safety net.
 *
 * WordPress opens the core Navigation overlay with the Interactivity API
 * (an ES module). If that module never runs (a caching or "optimise JS"
 * plugin rewrites it, an old browser, a static export of the site), the
 * burger button does nothing. This plain script waits a moment after each
 * tap and only steps in when WordPress has not opened or closed the menu
 * itself, so it never fights the native behaviour.
 */
( function () {
	var OPEN = 'is-menu-open';
	var WAIT = 250;

	function containerFor( el ) {
		var nav = el.closest( '.wp-block-navigation' );
		return nav && nav.querySelector( '.wp-block-navigation__responsive-container' );
	}

	function setOpen( container, open ) {
		if ( ! container || container.classList.contains( OPEN ) === open ) {
			return;
		}
		var dialog = container.querySelector( '.wp-block-navigation__responsive-dialog' );
		container.classList.toggle( OPEN, open );
		container.classList.toggle( 'has-modal-open', open );
		document.documentElement.classList.toggle( 'has-modal-open', open );
		if ( dialog ) {
			if ( open ) {
				dialog.setAttribute( 'role', 'dialog' );
				dialog.setAttribute( 'aria-modal', 'true' );
				dialog.setAttribute( 'aria-label', 'Menu' );
			} else {
				dialog.removeAttribute( 'role' );
				dialog.removeAttribute( 'aria-modal' );
			}
		}
		var focusTarget = open
			? container.querySelector( '.wp-block-navigation__responsive-container-close' )
			: container.closest( '.wp-block-navigation' ).querySelector( '.wp-block-navigation__responsive-container-open' );
		if ( focusTarget ) {
			focusTarget.focus();
		}
	}

	function later( container, open ) {
		setTimeout( function () { setOpen( container, open ); }, WAIT );
	}

	document.addEventListener( 'click', function ( e ) {
		var t = e.target;
		if ( ! t.closest ) {
			return;
		}
		if ( t.closest( '.wp-block-navigation__responsive-container-open' ) ) {
			later( containerFor( t ), true );
		} else if ( t.closest( '.wp-block-navigation__responsive-container-close' ) ) {
			later( containerFor( t ), false );
		} else if ( t.closest( '.wp-block-navigation__responsive-container.is-menu-open a[href]' ) ) {
			// Following a link (including #anchors on the same page) closes the menu.
			later( t.closest( '.wp-block-navigation__responsive-container' ), false );
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		var open = document.querySelector( '.wp-block-navigation__responsive-container.is-menu-open' );
		if ( ! open ) {
			return;
		}
		if ( e.key === 'Escape' ) {
			later( open, false );
			return;
		}
		// Keep Tab inside the open menu (WordPress does this itself when its script runs).
		if ( e.key === 'Tab' && ! e.defaultPrevented ) {
			var items = Array.prototype.filter.call(
				open.querySelectorAll( 'a[href], button:not([disabled])' ),
				function ( el ) { return el.offsetParent !== null && el.tabIndex !== -1; }
			);
			if ( ! items.length ) {
				return;
			}
			var first = items[ 0 ], last = items[ items.length - 1 ];
			if ( e.shiftKey && document.activeElement === first ) {
				last.focus();
				e.preventDefault();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				first.focus();
				e.preventDefault();
			} else if ( ! open.contains( document.activeElement ) ) {
				first.focus();
				e.preventDefault();
			}
		}
	} );
}() );
