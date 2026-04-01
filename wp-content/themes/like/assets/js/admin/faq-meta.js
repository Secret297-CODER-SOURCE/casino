/**
 * FAQ Meta Box — admin JS
 * Handles: add row, remove row, re-index names on submit
 *
 * No build step required — plain ES2017, no dependencies.
 * Place at: assets/js/faq-meta.js
 */

( function () {
    'use strict';

    const wrap      = document.getElementById( 't1-faq-wrap' );
    if ( ! wrap ) return;

    const rowsEl    = document.getElementById( 't1-faq-rows' );
    const addBtn    = document.getElementById( 't1-faq-add' );
    const template  = document.getElementById( 't1-faq-template' );
    const form      = wrap.closest( 'form' );

    // ── Add row ──────────────────────────────────────────────
    addBtn.addEventListener( 'click', () => {
        const index  = rowsEl.querySelectorAll( '.t1-faq-row' ).length;
        const clone  = template.content.cloneNode( true );
        applyIndex( clone, index );
        rowsEl.appendChild( clone );
        // Focus first input in new row
        rowsEl.lastElementChild.querySelector( 'input' )?.focus();
    } );

    // ── Remove row (delegated) ────────────────────────────────
    rowsEl.addEventListener( 'click', ( e ) => {
        const btn = e.target.closest( '.t1-faq-row__remove' );
        if ( ! btn ) return;
        btn.closest( '.t1-faq-row' ).remove();
        reindexAll();
    } );

    // ── Re-index before form submit ───────────────────────────
    if ( form ) {
        form.addEventListener( 'submit', reindexAll );
    }

    // ── Helpers ───────────────────────────────────────────────

    /**
     * Replace __INDEX__ placeholder with a real numeric index.
     * Works on a DocumentFragment (template clone) or a live element.
     */
    function applyIndex( node, index ) {
        node.querySelectorAll( '[name]' ).forEach( el => {
            el.name = el.name.replace( '__INDEX__', index );
        } );
        node.querySelectorAll( '[data-index]' ).forEach( el => {
            el.dataset.index = index;
        } );
    }

    /**
     * Walk all existing rows and reassign sequential indexes.
     * Called after any removal so the PHP $_POST array has no gaps.
     */
    function reindexAll() {
        rowsEl.querySelectorAll( '.t1-faq-row' ).forEach( ( row, i ) => {
            row.dataset.index = i;
            row.querySelectorAll( '[name]' ).forEach( el => {
                // Replace whatever numeric (or __INDEX__) index is there
                el.name = el.name.replace( /t1_faq\[([^\]]+)\]/, `t1_faq[${ i }]` );
            } );
        } );
    }

} )();