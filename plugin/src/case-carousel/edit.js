import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';

const CARD = [
	'iws/case-card',
	{},
	[ [ 'iws/lite-video', { kicker: 'Watch' } ] ],
];
const TEMPLATE = [ CARD, CARD, CARD ];

export default function Edit( { attributes, setAttributes } ) {
	const { moreText, moreUrl } = attributes;
	const blockProps = useBlockProps( { className: 'iws-cases' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-cases__track' },
		{
			template: TEMPLATE,
			allowedBlocks: [ 'iws/case-card' ],
			orientation: 'horizontal',
		}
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
				<p className="iws-cases__hint">
					{ __(
						'On the site the middle card shows large and the others slide in from the sides.',
						'iws-blocks'
					) }
				</p>
				<div className="iws-cases__stage">
					<ul { ...innerBlocksProps } />
				</div>
				<p className="iws-cases__more">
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
