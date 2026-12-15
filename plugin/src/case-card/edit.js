import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

const TEMPLATE = [ [ 'iws/lite-video', { kicker: 'Watch' } ] ];

export default function Edit( { attributes, setAttributes } ) {
	const { linkText, linkUrl } = attributes;
	const blockProps = useBlockProps( { className: 'iws-case' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-case__video' },
		{
			template: TEMPLATE,
			templateLock: 'all',
			allowedBlocks: [ 'iws/lite-video' ],
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Full case study', 'iws-blocks' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Link address', 'iws-blocks' ) }
						help={ __(
							'The link under the video is hidden until this is set.',
							'iws-blocks'
						) }
						value={ linkUrl }
						onChange={ ( next ) =>
							setAttributes( { linkUrl: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<li { ...blockProps }>
				<div className="iws-case__body">
					<div { ...innerBlocksProps } />
					<p className="iws-case__more">
						<RichText
							tagName="span"
							value={ linkText }
							onChange={ ( next ) =>
								setAttributes( { linkText: next } )
							}
							placeholder={ __(
								'Read the full case study',
								'iws-blocks'
							) }
							allowedFormats={ [] }
						/>{ ' ' }
						<span aria-hidden="true">→</span>
					</p>
				</div>
			</li>
		</>
	);
}
