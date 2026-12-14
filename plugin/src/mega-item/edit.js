import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

const FULL_TEMPLATE = [
	[
		'core/columns',
		{},
		[
			[
				'core/column',
				{},
				[
					[
						'core/paragraph',
						{
							className: 'is-style-eyebrow',
							placeholder: __( 'Group label', 'iws-blocks' ),
						},
					],
					[ 'iws/menu-link' ],
					[ 'iws/menu-link' ],
				],
			],
			[ 'core/column', {}, [ [ 'iws/menu-link' ] ] ],
			[ 'core/column', {}, [ [ 'iws/menu-link' ] ] ],
		],
	],
];
const COMPACT_TEMPLATE = [ [ 'iws/menu-link' ], [ 'iws/menu-link' ] ];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { label, url, panel, tone, highlight } = attributes;

	// Show the panel while this item, or a block inside it, is selected.
	const { isActive, hasPanel } = useSelect(
		( select ) => {
			const editor = select( blockEditorStore );
			return {
				isActive:
					editor.isBlockSelected( clientId ) ||
					editor.hasSelectedInnerBlock( clientId, true ),
				hasPanel: editor.getBlockCount( clientId ) > 0,
			};
		},
		[ clientId ]
	);

	const blockProps = useBlockProps( {
		className: [
			'iws-mnav__item',
			`is-${ panel }`,
			`is-${ tone }`,
			highlight ? 'is-highlight' : '',
			isActive ? 'is-open' : '',
		]
			.filter( Boolean )
			.join( ' ' ),
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-mnav__panel-inner' },
		{
			template: 'compact' === panel ? COMPACT_TEMPLATE : FULL_TEMPLATE,
			templateLock: false,
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Menu item', 'iws-blocks' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Link', 'iws-blocks' ) }
						help={ __(
							'Where the item goes when there is no panel, or when JavaScript is off.',
							'iws-blocks'
						) }
						value={ url }
						onChange={ ( value ) =>
							setAttributes( { url: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Panel', 'iws-blocks' ) }
						value={ panel }
						options={ [
							{
								label: __( 'Wide panel', 'iws-blocks' ),
								value: 'full',
							},
							{
								label: __( 'Small dropdown', 'iws-blocks' ),
								value: 'compact',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { panel: value } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Panel color', 'iws-blocks' ) }
						value={ tone }
						options={ [
							{
								label: __( 'Light', 'iws-blocks' ),
								value: 'light',
							},
							{
								label: __( 'Dark', 'iws-blocks' ),
								value: 'dark',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { tone: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Highlight in the menu (Champagne)',
							'iws-blocks'
						) }
						checked={ highlight }
						onChange={ ( value ) =>
							setAttributes( { highlight: value } )
						}
					/>
					{ ! hasPanel && (
						<p className="components-base-control__help">
							{ __(
								'No blocks inside: this item is a plain link.',
								'iws-blocks'
							) }
						</p>
					) }
				</PanelBody>
			</InspectorControls>
			<li { ...blockProps }>
				<span className="iws-mnav__top iws-mnav__toggle">
					<RichText
						tagName="span"
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
						placeholder={ __( 'Label', 'iws-blocks' ) }
						allowedFormats={ [] }
						withoutInteractiveFormatting
						disableLineBreaks
					/>
					<svg
						className="iws-mnav__chev"
						width="12"
						height="12"
						viewBox="0 0 12 12"
						aria-hidden="true"
					>
						<path
							d="M2.5 4.5L6 8l3.5-3.5"
							stroke="currentColor"
							strokeWidth="1.6"
							fill="none"
						/>
					</svg>
				</span>
				<div className="iws-mnav__panel">
					<div { ...innerBlocksProps } />
				</div>
			</li>
		</>
	);
}
