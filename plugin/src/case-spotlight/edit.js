import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

const STORY = [
	'iws/case-story',
	{},
	[ [ 'iws/lite-video', { kicker: 'Watch' } ] ],
];
const TEMPLATE = [ STORY, STORY, STORY ];

export default function Edit( { attributes, setAttributes } ) {
	const { moreText, moreUrl } = attributes;
	const blockProps = useBlockProps( { className: 'iws-spot' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-spot__list' },
		{ template: TEMPLATE, allowedBlocks: [ 'iws/case-story' ] }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'More link', 'iws-blocks' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Link address', 'iws-blocks' ) }
						help={ __(
							'Where "See more case studies" goes, such as the case study archive.',
							'iws-blocks'
						) }
						value={ moreUrl }
						onChange={ ( next ) =>
							setAttributes( { moreUrl: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<p className="iws-spot__hint">
					{ __(
						'On the site the names sit in a list beside one large player; choosing a name plays that story.',
						'iws-blocks'
					) }
				</p>
				<ul { ...innerBlocksProps } />
				<p className="iws-spot__more">
					<RichText
						tagName="span"
						value={ moreText }
						onChange={ ( next ) =>
							setAttributes( { moreText: next } )
						}
						placeholder={ __(
							'See more case studies',
							'iws-blocks'
						) }
						allowedFormats={ [] }
					/>{ ' ' }
					<span aria-hidden="true">→</span>
				</p>
			</div>
		</>
	);
}
