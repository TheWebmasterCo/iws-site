import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { Notice, PanelBody, TextControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { shortcode } = attributes;
	const blockProps = useBlockProps( {
		className: 'iws-reviews is-fallback',
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{},
		{ allowedBlocks: [ 'core/quote', 'core/group', 'core/paragraph' ] }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Reviews plugin', 'iws-blocks' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Shortcode', 'iws-blocks' ) }
						help={ __(
							'For example [brb_collection id="123"]. Turn the plugin\'s schema/rich-snippet option off. While the plugin is missing, the cards below show instead.',
							'iws-blocks'
						) }
						value={ shortcode }
						onChange={ ( next ) =>
							setAttributes( { shortcode: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Notice status="info" isDismissible={ false }>
					{ shortcode
						? __(
								'On the site, the reviews plugin feed replaces these cards when it is active.',
								'iws-blocks'
							)
						: __(
								'Add the reviews plugin shortcode in the sidebar. Until then these cards show.',
								'iws-blocks'
							) }
				</Notice>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
