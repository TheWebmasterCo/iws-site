import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

const TEMPLATE = [
	[ 'iws/mega-item', { label: __( 'Menu item', 'iws-blocks' ) } ],
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: 'iws-mnav is-enhanced is-editor',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-mnav__list' },
		{
			template: TEMPLATE,
			orientation: 'horizontal',
			templateLock: false,
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Menu', 'iws-blocks' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Menu name for screen readers',
							'iws-blocks'
						) }
						value={ attributes.ariaLabel }
						onChange={ ( ariaLabel ) =>
							setAttributes( { ariaLabel } )
						}
					/>
					<p className="components-base-control__help">
						{ __(
							'Select an item to edit its panel. Up to 1160px wide the menu becomes a full-page menu with a Menu button; the Mobile Menu Extras block shows only there.',
							'iws-blocks'
						) }
					</p>
				</PanelBody>
			</InspectorControls>
			<nav { ...blockProps }>
				<div { ...innerBlocksProps } />
			</nav>
		</>
	);
}
