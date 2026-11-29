import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';

const TEMPLATE = [
	[
		'core/paragraph',
		{
			className: 'is-style-eyebrow',
			placeholder: __( 'Label', 'iws-blocks' ),
		},
	],
	[
		'core/heading',
		{ level: 3, placeholder: __( 'The question or offer', 'iws-blocks' ) },
	],
	[
		'core/paragraph',
		{ placeholder: __( 'One or two sentences.', 'iws-blocks' ) },
	],
	[
		'core/group',
		{
			className: 'iws-cta-card__facts',
			layout: { type: 'grid', columnCount: 3, minimumColumnWidth: null },
		},
		[
			[ 'iws/stat', { className: 'is-style-chip' } ],
			[ 'iws/stat', { className: 'is-style-chip' } ],
			[ 'iws/stat', { className: 'is-style-chip' } ],
		],
	],
	[ 'core/buttons', {}, [ [ 'core/button' ] ] ],
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'iws-cta-card' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Behavior', 'iws-blocks' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Stay in view while scrolling',
							'iws-blocks'
						) }
						help={ __(
							'Use in a column beside long text. Turns off on phones.',
							'iws-blocks'
						) }
						checked={ attributes.sticky }
						onChange={ ( sticky ) => setAttributes( { sticky } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<aside { ...innerBlocksProps } />
		</>
	);
}
