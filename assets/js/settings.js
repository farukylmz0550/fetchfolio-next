/**
 * FetchFolio Next settings screen: repeatable rows.
 *
 * Admin-only, progressive enhancement: without JavaScript the existing
 * rows still save; only adding, removing and reordering rows needs this
 * script. Used by the Social Links and Profile tabs.
 *
 * @package fetchfolio-next
 */

( function () {
	'use strict';

	/**
	 * Wire up one repeatable row list.
	 *
	 * @param {Object} config
	 * @param {string} config.rowsId     Id of the container holding the rows.
	 * @param {string} config.addId      Id of the "add row" button.
	 * @param {string} config.templateId Id of the row <template>.
	 * @param {number} [config.max]      Optional row cap.
	 */
	function setupRepeatable( config ) {
		var rows = document.getElementById( config.rowsId );
		var add = document.getElementById( config.addId );
		if ( ! rows || ! add ) {
			return;
		}

		var template = document.getElementById( config.templateId );
		if ( ! template ) {
			return;
		}

		// Monotonic index: never reuses a removed row's field names, so a
		// stale index can never overwrite a surviving row on save.
		var nextIndex = rows.querySelectorAll( '.ffn-social-row' ).length;

		function rowCount() {
			return rows.querySelectorAll( '.ffn-social-row' ).length;
		}

		function refreshAddButton() {
			add.disabled = !! config.max && rowCount() >= config.max;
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
			var row = event.target.closest( '.ffn-social-row' );
			if ( ! row ) {
				return;
			}

			if ( event.target.closest( '.ffn-social-remove' ) ) {
				row.remove();
				refreshAddButton();
			} else if ( event.target.closest( '.ffn-row-up' ) && row.previousElementSibling ) {
				row.parentNode.insertBefore( row, row.previousElementSibling );
			} else if ( event.target.closest( '.ffn-row-down' ) && row.nextElementSibling ) {
				row.parentNode.insertBefore( row.nextElementSibling, row );
			}
		} );

		refreshAddButton();
	}

	setupRepeatable( {
		rowsId: 'ffn-social-rows',
		addId: 'ffn-social-add',
		templateId: 'ffn-social-row-template',
		max: 6
	} );

	setupRepeatable( {
		rowsId: 'ffn-profile-rows',
		addId: 'ffn-profile-add',
		templateId: 'ffn-profile-row-template'
	} );
}() );
