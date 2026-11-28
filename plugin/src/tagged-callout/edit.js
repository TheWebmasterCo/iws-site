import { __ } from '@wordpress/i18n';
import {
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';

const ALLOWED = [ 'core/paragraph', 'core/list', 'core/buttons' ];
const TEMPLATE = [
	[
		'core/paragraph',
		{
			placeholder: __(
				'The one point readers should remember…',
				'iws-blocks'
			),
		},
	],
];

export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( { className: 'iws-callout' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-callout__body' },
		{ allowedBlocks: ALLOWED, template: TEMPLATE }
	);

	return (
		<aside { ...blockProps }>
			<RichText
				tagName="span"
				className="iws-callout__tag"
				value={ attributes.tag }
				onChange={ ( tag ) => setAttributes( { tag } ) }
				placeholder={ __( 'Tag', 'iws-blocks' ) }
				allowedFormats={ [] }
			/>
			<div { ...innerBlocksProps } />
		</aside>
	);
}
