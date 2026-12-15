/**
 * FetchFolio Next settings screen: repeatable Social Links rows.
 *
 * Admin-only, progressive enhancement: without JavaScript the existing
 * rows still save; only adding new rows needs this script.
 *
 * @package fetchfolio-next
 */

( function () {
	'use strict';

	var MAX_LINKS = 6;

	var rows = document.getElementById( 'ffn-social-rows' );
	var add  = document.getElementById( 'ffn-social-add' );
	if ( ! rows || ! add ) {
		return;
	}

	var template = document.getElementById( 'ffn-social-row-template' );
	if ( ! template ) {
		return;
	}

	// Monotonic index: never reuses a removed row's field names, so a
	// stale index can never overwrite a surviving row on save.
	var nextIndex = rows.querySelectorAll( '.ffn-social-row' ).length;

	function refreshAddButton() {
		add.disabled = rows.querySelectorAll( '.ffn-social-row' ).length >= MAX_LINKS;
	}

	add.addEventListener( 'click', function () {
		if ( add.disabled ) {
			return;
		}
		var html = template.innerHTML.replace( /INDEX/g, String( nextIndex++ ) );
		rows.insertAdjacentHTML( 'beforeend', html );
		refreshAddButton();
		var last = rows.querySelector( '.ffn-social-row:last-child input[type="text"]' );
		if ( last ) {
			last.focus();
		}
	} );

	rows.addEventListener( 'click', function ( event ) {
		var button = event.target.closest( '.ffn-social-remove' );
		if ( ! button ) {
			return;
		}
		var row = button.closest( '.ffn-social-row' );
		if ( row ) {
			row.remove();
			refreshAddButton();
		}
	} );

	refreshAddButton();
}() );
