/**
 * FetchFolio Next settings screen: repeatable rows.
 *
 * Admin-only, progressive enhancement: without JavaScript the existing
 * rows still save; only adding, removing and reordering rows needs this
 * script. Used by the Social Links and Homepage tabs.
 *
 * @package fetchfolio-next
 */

( function () {
	'use strict';

	/**
	 * Keep the label/text placeholders in step with the selected page.
	 *
	 * @param {HTMLSelectElement} select Page selector of one section row.
	 */
	function syncSectionRow( select ) {
		var option = select.options[ select.selectedIndex ];
		var row = select.closest( '.ffn-section-row' );
		if ( ! option || ! row ) {
			return;
		}

		var label = row.querySelector( '.ffn-section-label' );
		var value = row.querySelector( '.ffn-section-value' );
		if ( label ) label.placeholder = option.dataset.title || '';
		if ( value ) value.placeholder = option.dataset.excerpt || '';
	}

	/**
	 * Wire up one repeatable row list.
	 *
	 * @param {Object} config
	 * @param {string} config.rowsId        Id of the container holding the rows.
	 * @param {string} config.addId         Id of the "add row" button.
	 * @param {string} config.templateId    Id of the row <template>.
	 * @param {string} config.rowClass      Class of one row.
	 * @param {string} config.removeClass   Class of the remove button.
	 * @param {string} [config.focusSelector] Element to focus after adding a row.
	 * @param {Function} [config.onAdd]     Called with the new row element.
	 * @param {number} [config.max]         Optional row cap.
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

		var rowSelector = '.' + config.rowClass;

		// Monotonic index: never reuses a removed row's field names, so a
		// stale index can never overwrite a surviving row on save.
		var nextIndex = rows.querySelectorAll( rowSelector ).length;

		function rowCount() {
			return rows.querySelectorAll( rowSelector ).length;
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

			var row = rows.querySelector( rowSelector + ':last-child' );
			if ( row && config.onAdd ) {
				config.onAdd( row );
			}
			refreshAddButton();

			var focus = row && config.focusSelector ? row.querySelector( config.focusSelector ) : null;
			if ( focus ) {
				focus.focus();
			}
		} );

		rows.addEventListener( 'click', function ( event ) {
			var row = event.target.closest( rowSelector );
			if ( ! row ) {
				return;
			}

			if ( event.target.closest( '.' + config.removeClass ) ) {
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
		rowsId: 'ffn-section-rows',
		addId: 'ffn-section-add',
		templateId: 'ffn-section-row-template',
		rowClass: 'ffn-section-row',
		removeClass: 'ffn-section-remove',
		focusSelector: '.ffn-section-page',
		onAdd: function ( row ) {
			var select = row.querySelector( '.ffn-section-page' );
			if ( select ) syncSectionRow( select );
		}
	} );

	// Retargeting a row updates its placeholders immediately.
	document.addEventListener( 'change', function ( event ) {
		var select = event.target.closest( '.ffn-section-page' );
		if ( select ) {
			syncSectionRow( select );
		}
	} );

	setupRepeatable( {
		rowsId: 'ffn-social-rows',
		addId: 'ffn-social-add',
		templateId: 'ffn-social-row-template',
		rowClass: 'ffn-social-row',
		removeClass: 'ffn-social-remove',
		focusSelector: 'input[type="text"]',
		max: 6
	} );

	/**
	 * Mirror the appearance inputs into the live preview.
	 */
	function setupPreview() {
		var preview = document.getElementById( 'ffn-preview' );
		if ( ! preview ) {
			return;
		}

		function set( name, value ) {
			if ( value ) preview.style.setProperty( name, value );
		}

		document.addEventListener( 'input', function ( event ) {
			var input = event.target;
			if ( input.matches( 'input[type="color"]' ) ) {
				var match = input.name.match( /^(colors|ansi)\[([^\]]+)\]$/ );
				if ( ! match ) return;
				set( ( match[ 1 ] === 'colors' ? '--ff-pv-' : '--ff-pv-ansi-' ) + match[ 2 ], input.value );
			} else if ( input.id === 'ffn_font_size' ) {
				set( '--ff-pv-size', input.value + 'px' );
			} else if ( input.id === 'ffn_line_height' ) {
				set( '--ff-pv-lh', input.value );
			}
		} );

		document.addEventListener( 'change', function ( event ) {
			var select = event.target;
			if ( ! select.matches( 'select[name$="_font"]' ) ) return;
			var option = select.options[ select.selectedIndex ];
			if ( option && option.dataset.stack ) {
				set( '--ff-pv-font', option.dataset.stack );
			}
		} );
	}

	/**
	 * Wrap the selected ASCII Art text in a color marker.
	 */
	function setupAsciiColors() {
		var toolbar = document.getElementById( 'ffn-ascii-colors' );
		var textarea = document.getElementById( 'ffn_ascii' );
		if ( ! toolbar || ! textarea ) {
			return;
		}

		toolbar.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( 'button[data-color]' );
			if ( ! button ) return;

			var color = button.dataset.color;
			var start = textarea.selectionStart;
			var end = textarea.selectionEnd;
			var selected = textarea.value.slice( start, end );
			var insert = color ? '{' + color + '}' + selected + '{/}' : '{/}';

			textarea.setRangeText( insert, start, end, 'end' );
			if ( color && ! selected ) {
				// Put the caret between the opening and closing marker.
				var caret = start + color.length + 2;
				textarea.selectionStart = caret;
				textarea.selectionEnd = caret;
			}
			textarea.focus();
		} );
	}

	setupAsciiColors();
	setupPreview();
}() );
