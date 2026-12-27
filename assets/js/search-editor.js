/**
 * Shows the search button that is made from the field of an earlier header.
 *
 * That field is hidden on phones, and the editor does not draw a hidden block.
 * The setting goes once the block has the Icon style, in the same step, so that
 * one Undo brings the field back as it was. inc/search.php does the same for a
 * header that is saved with both.
 */

const { createHigherOrderComponent } = window.wp.compose;
const { createElement, useEffect } = window.wp.element;
const { useDispatch } = window.wp.data;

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
			const { __unstableMarkNextChangeAsNotPersistent: joinLastStep } =
				useDispatch( 'core/block-editor' );

			useEffect( () => {
				if ( isHidden ) {
					const { blockVisibility, ...metadata } =
						attributes.metadata;
					joinLastStep();
					setAttributes( { metadata } );
				}
			}, [ isHidden, attributes.metadata, joinLastStep, setAttributes ] );

			return createElement( BlockEdit, props );
		},
	'withShownButton'
);

window.wp.hooks.addFilter(
	'editor.BlockEdit',
	'plastc/search-button',
	withShownButton
);
