/* Testimonials carousel: native scroll-snap, arrows, dots, keyboard, gentle autoplay. */
( function () {
	document.querySelectorAll( '.ks-carousel' ).forEach(
		function ( root ) {
			var track   = root.querySelector( '.ks-carousel__track' );
			var slides  = Array.prototype.slice.call( track.children );
			var dots    = root.querySelector( '.ks-carousel__dots' );
			var current = 0;
			var timer   = null;
			var reduce  = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

			if ( slides.length < 2 ) {
					root.querySelector( '.ks-carousel__controls' ).hidden = true;
					return;
			}

			slides.forEach(
				function ( s, i ) {
					var b  = document.createElement( 'button' );
					b.type = 'button';
					b.setAttribute( 'aria-label', 'Show testimonial ' + ( i + 1 ) );
					b.addEventListener(
						'click',
						function () {
							go( i ); }
					);
					dots.appendChild( b );
				}
			);

			function go( i ) {
				current = ( i + slides.length ) % slides.length;
				track.scrollTo( { left: slides[ current ].offsetLeft - track.offsetLeft, behavior: reduce ? 'auto' : 'smooth' } );
				mark();
			}
			function mark() {
					Array.prototype.forEach.call(
						dots.children,
						function ( d, i ) {
							d.setAttribute( 'aria-current', i === current ? 'true' : 'false' );
						}
					);
			}
			track.addEventListener(
				'scroll',
				function () {
					var i = Math.round( track.scrollLeft / track.clientWidth );
					if ( i !== current ) {
						current = i; mark(); }
				},
				{ passive: true }
			);

			root.querySelector( '.ks-carousel__prev' ).addEventListener(
				'click',
				function () {
					go( current - 1 ); }
			);
			root.querySelector( '.ks-carousel__next' ).addEventListener(
				'click',
				function () {
					go( current + 1 ); }
			);
			track.addEventListener(
				'keydown',
				function ( e ) {
					if ( 'ArrowRight' === e.key ) {
						e.preventDefault(); go( current + 1 ); }
					if ( 'ArrowLeft' === e.key ) {
						e.preventDefault(); go( current - 1 ); }
				}
			);

			function start() {
				if ( ! reduce && ! timer ) {
						timer = setInterval(
							function () {
								go( current + 1 ); },
							8000
						); } }
			function stop() {
				clearInterval( timer ); timer = null; }
			root.addEventListener( 'mouseenter', stop );
			root.addEventListener( 'mouseleave', start );
			root.addEventListener( 'focusin', stop );
			root.addEventListener( 'touchstart', stop, { passive: true } );
			mark();
			start();
		}
	);
}() );
