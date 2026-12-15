import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, ToggleControl } from '@wordpress/components';

const TEMPLATE = [
	[ 'iws/pillar', { icon: 'make', short: __( 'Make', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'keep', short: __( 'Keep', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'invest', short: __( 'Invest', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'team', short: __( 'Team', 'iws-blocks' ) } ],
];

export default function Edit( { attributes, setAttributes } ) {
	const { steps, alternate } = attributes;
	const blockProps = useBlockProps( {
		className: 'iws-pillars' + ( alternate ? ' is-alternating' : '' ),
	} );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
		allowedBlocks: [ 'iws/pillar' ],
		orientation: 'vertical',
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Layout', 'iws-blocks' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Step strip in each band', 'iws-blocks' ) }
						help={ __(
							'Repeats a linked "01 Make · 02 Keep…" strip at the top of every pillar.',
							'iws-blocks'
						) }
						checked={ steps }
						onChange={ ( next ) =>
							setAttributes( { steps: next } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Alternate emblem side', 'iws-blocks' ) }
						checked={ alternate }
						onChange={ ( next ) =>
							setAttributes( { alternate: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<ol { ...innerBlocksProps } />
		</>
	);
}
