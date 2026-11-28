import { __ } from '@wordpress/i18n';
import { useEffect } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import {
	RichText,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';

const TEMPLATE = [
	[
		'core/heading',
		{ level: 3, placeholder: __( 'Card title', 'iws-blocks' ) },
	],
	[
		'core/paragraph',
		{ placeholder: __( 'One or two sentences.', 'iws-blocks' ) },
	],
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { number, label } = attributes;

	// New cards number themselves from their position (01, 02…); editors can overwrite it.
	const position = useSelect(
		( select ) => select( blockEditorStore ).getBlockIndex( clientId ) + 1,
		[ clientId ]
	);
	useEffect( () => {
		if ( ! number ) {
			setAttributes( { number: String( position ).padStart( 2, '0' ) } );
		}
		// Only on first insert: never renumber a card an editor already set.
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [] );

	const blockProps = useBlockProps( { className: 'iws-num' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-num__body' },
		{
			template: TEMPLATE,
			allowedBlocks: [
				'core/heading',
				'core/paragraph',
				'core/list',
				'core/buttons',
			],
		}
	);

	return (
		<div { ...blockProps }>
			<p className="iws-num__meta">
				<RichText
					tagName="span"
					className="iws-num__n"
					value={ number }
					onChange={ ( next ) => setAttributes( { number: next } ) }
					placeholder="01"
					allowedFormats={ [] }
				/>
				<span aria-hidden="true"> · </span>
				<RichText
					tagName="span"
					className="iws-num__label"
					value={ label }
					onChange={ ( next ) => setAttributes( { label: next } ) }
					placeholder={ __( 'Label', 'iws-blocks' ) }
					allowedFormats={ [] }
				/>
			</p>
			<div { ...innerBlocksProps } />
		</div>
	);
}
