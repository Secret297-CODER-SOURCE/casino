( function () {
    const popup    = document.getElementById( 'like-popup' );
    if ( ! popup ) return;

    const backdrop = document.getElementById( 'like-popup-backdrop' );
    const closeBtn = document.getElementById( 'like-popup-close' );
    const cancelBtn = document.getElementById( 'like-popup-cancel' );
    const trigger  = popup.dataset.trigger;
    const delay    = parseInt( popup.dataset.delay, 10 ) * 1000;
    let shown      = false;

    function openPopup() {
        if ( shown ) return;
        shown = true;
        popup.classList.add( 'like-popup--visible' );
        popup.setAttribute( 'aria-hidden', 'false' );
        document.body.style.overflow = 'hidden';
    }

    function closePopup() {
        popup.classList.remove( 'like-popup--visible' );
        popup.setAttribute( 'aria-hidden', 'true' );
        document.body.style.overflow = '';
    }

    if ( trigger === 'scroll' ) {
        const initialScrollY = window.scrollY;

        window.addEventListener( 'scroll', function onScroll() {
            if ( window.scrollY > initialScrollY + 100 ) {
                openPopup();
                window.removeEventListener( 'scroll', onScroll );
            }
        }, { passive: true } );
    } else {
        setTimeout( openPopup, delay );
    }

    closeBtn.addEventListener( 'click', closePopup );
    backdrop.addEventListener( 'click', closePopup );
    document.addEventListener( 'keydown', function ( e ) {
        if ( e.key === 'Escape' ) closePopup();
    } );
    if ( cancelBtn ) {
        cancelBtn.addEventListener( 'click', closePopup );
    }
} )();