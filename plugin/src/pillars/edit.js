import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

const TEMPLATE = [
	[ 'iws/pillar', { icon: 'make', short: __( 'Make', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'keep', short: __( 'Keep', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'invest', short: __( 'Invest', 'iws-blocks' ) } ],
	[ 'iws/pillar', { icon: 'team', short: __( 'Team', 'iws-blocks' ) } ],
];

export default function Edit() {
	const blockProps = useBlockProps( { className: 'iws-pillars' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: TEMPLATE,
		allowedBlocks: [ 'iws/pillar' ],
		orientation: 'vertical',
	} );

	return <ol { ...innerBlocksProps } />;
}
