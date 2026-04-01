( function () {
	'use strict';

	function initFaq() {
		const items = document.querySelectorAll( '.t1-faq__item' );

		if ( ! items.length ) return;

		items.forEach( item => {
			const question = item.querySelector( '.t1-faq__question' );
			if ( ! question ) return;

			question.setAttribute( 'role', 'button' );
			question.setAttribute( 'tabindex', '0' );

			const toggle = () => {
				const isOpen = item.classList.contains( 'is-open' );

				// Collapse all
				items.forEach( el => el.classList.remove( 'is-open' ) );

				// Open clicked one only if it was closed
				if ( ! isOpen ) {
					item.classList.add( 'is-open' );
				}
			};

			question.addEventListener( 'click', toggle );
			question.addEventListener( 'keydown', e => {
				if ( e.key === 'Enter' || e.key === ' ' ) {
					e.preventDefault();
					toggle();
				}
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initFaq );
	} else {
		initFaq();
	}

} )();