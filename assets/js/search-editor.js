/**
 * Shows the search button that is made from the field of an earlier header.
 *
 * That field is hidden on phones, and the editor does not draw a hidden block.
 * The setting goes once the block has the Icon style. inc/search.php does the
 * same for a header that is saved with both.
 */

const { createHigherOrderComponent } = window.wp.compose;
const { createElement, useEffect } = window.wp.element;

const isEarlierField = ( { buttonPosition, className = '', metadata } ) =>
	buttonPosition === 'no-button' &&
	className.split( ' ' ).includes( 'is-style-icon' ) &&
	JSON.stringify( metadata?.blockVisibility ) ===
		'{"viewport":{"mobile":false}}';

const withShownButton = createHigherOrderComponent(
	( BlockEdit ) =>
		function SearchEdit( props ) {
			const { attributes, name, setAttributes } = props;
			const isHidden =
				name === 'core/search' && isEarlierField( attributes );

			useEffect( () => {
				if ( isHidden ) {
					const { blockVisibility, ...metadata } =
						attributes.metadata;
					setAttributes( { metadata } );
				}
			}, [ isHidden, attributes.metadata, setAttributes ] );

			return createElement( BlockEdit, props );
		},
	'withShownButton'
);

window.wp.hooks.addFilter(
	'editor.BlockEdit',
	'plastc/search-button',
	withShownButton
);
