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
	const { linkUrl } = attributes;
	const blockProps = useBlockProps( { className: 'iws-story' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-story__panel' },
		{
			template: TEMPLATE,
			templateLock: false,
			allowedBlocks: [ 'iws/lite-video', 'core/paragraph' ],
		}
	);
	const text = ( key, placeholder, className, tagName = 'span' ) => (
		<RichText
			tagName={ tagName }
			className={ className }
			value={ attributes[ key ] }
			onChange={ ( next ) => setAttributes( { [ key ]: next } ) }
			placeholder={ placeholder }
			allowedFormats={ [] }
		/>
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
				<div className="iws-story__tab">
					{ text(
						'role',
						__( 'Who they are (optional)', 'iws-blocks' ),
						'iws-story__role'
					) }
					{ text(
						'name',
						__( 'Client name', 'iws-blocks' ),
						'iws-story__name'
					) }
					{ text(
						'summary',
						__( 'Their story in one line', 'iws-blocks' ),
						'iws-story__summary'
					) }
				</div>
				<div { ...innerBlocksProps } />
				<p className="iws-story__more">
					{ text(
						'linkText',
						__( 'Read the full case study', 'iws-blocks' ),
						undefined
					) }{ ' ' }
					<span aria-hidden="true">→</span>
				</p>
			</li>
		</>
	);
}
