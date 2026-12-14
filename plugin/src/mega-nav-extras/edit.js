import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

const TEMPLATE = [
	[ 'core/buttons', {}, [ [ 'core/button' ] ] ],
	[ 'iws/menu-link' ],
];

export default function Edit() {
	const blockProps = useBlockProps( { className: 'iws-mnav__extras' } );
	const innerBlocksProps = useInnerBlocksProps(
		{},
		{ template: TEMPLATE, templateLock: false }
	);

	return (
		<div { ...blockProps }>
			<p className="iws-mnav__extras-note">
				{ __(
					'Shown only in the full-page menu on phones and tablets',
					'iws-blocks'
				) }
			</p>
			<div { ...innerBlocksProps } />
		</div>
	);
}
