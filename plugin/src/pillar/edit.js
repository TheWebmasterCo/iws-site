import { __, sprintf } from '@wordpress/i18n';
import { useSelect } from '@wordpress/data';
import {
	InspectorControls,
	RichText,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';
import PillarIcon from './icons';

const ICON_OPTIONS = [
	{ value: 'make', label: __( 'Make: rising bars', 'iws-blocks' ) },
	{ value: 'keep', label: __( 'Keep: shield and lock', 'iws-blocks' ) },
	{ value: 'invest', label: __( 'Invest: sprout', 'iws-blocks' ) },
	{ value: 'team', label: __( 'Team: table with seats', 'iws-blocks' ) },
];

const TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __( 'The full text for this pillar.', 'iws-blocks' ) },
	],
];

export default function Edit( {
	attributes,
	setAttributes,
	clientId,
	context,
} ) {
	const { icon, short, label, title, summary, anchor } = attributes;

	// The strip mirrors the site: every pillar in this sequence, this one current.
	const steps = useSelect(
		( select ) => {
			const editor = select( blockEditorStore );
			const parent = editor.getBlockRootClientId( clientId );
			return editor
				.getBlocks( parent )
				.filter( ( b ) => b.name === 'iws/pillar' )
				.map( ( b ) => ( {
					id: b.clientId,
					short: b.attributes.short,
					icon: b.attributes.icon,
				} ) );
		},
		[ clientId ]
	);
	const index = steps.findIndex( ( s ) => s.id === clientId );

	const blockProps = useBlockProps( { className: 'iws-pillar' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-pillar__body' },
		{
			template: TEMPLATE,
			allowedBlocks: [ 'core/paragraph', 'core/list' ],
		}
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Pillar', 'iws-blocks' ) }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Emblem', 'iws-blocks' ) }
						value={ icon }
						options={ ICON_OPTIONS }
						onChange={ ( next ) => setAttributes( { icon: next } ) }
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Step label', 'iws-blocks' ) }
						help={ __(
							'One word for the step strip, such as Make.',
							'iws-blocks'
						) }
						value={ short }
						onChange={ ( next ) =>
							setAttributes( { short: next } )
						}
					/>
					{ ! anchor && (
						<p>
							{ __(
								'Add an HTML anchor (Advanced) so the menu and the step strip can link here.',
								'iws-blocks'
							) }
						</p>
					) }
				</PanelBody>
			</InspectorControls>
			<li { ...blockProps }>
				{ context[ 'iws/pillarShowSteps' ] && steps.length > 1 && (
					<nav
						className="iws-pillar__steps"
						aria-label={ sprintf(
							/* translators: 1: this step, 2: number of steps. */
							__( 'Step %1$d of %2$d', 'iws-blocks' ),
							index + 1,
							steps.length
						) }
					>
						<ol>
							{ steps.map( ( s, i ) => {
								let state = '';
								if ( i === index ) {
									state = 'is-current';
								} else if ( i < index ) {
									state = 'is-done';
								}
								return (
									<li key={ s.id } className={ state }>
										<span>
											<PillarIcon
												name={ s.icon }
												size={ 20 }
											/>
											<span>
												{ String( i + 1 ).padStart(
													2,
													'0'
												) }{ ' ' }
												{ s.short }
											</span>
										</span>
									</li>
								);
							} ) }
						</ol>
					</nav>
				) }
				<div className="iws-pillar__inner">
					<div className="iws-pillar__head">
						<div className="iws-pillar__emblem">
							<PillarIcon name={ icon } size={ 92 } />
						</div>
						<div className="iws-pillar__words">
							<RichText
								tagName="p"
								className="iws-pillar__label"
								value={ label }
								onChange={ ( next ) =>
									setAttributes( { label: next } )
								}
								placeholder={
									steps.length > 1
										? String( index + 1 ).padStart( 2, '0' )
										: __( 'Label', 'iws-blocks' )
								}
								allowedFormats={ [] }
							/>
							<RichText
								tagName="h3"
								className="iws-pillar__title"
								value={ title }
								onChange={ ( next ) =>
									setAttributes( { title: next } )
								}
								placeholder={ __( 'Make it.', 'iws-blocks' ) }
								allowedFormats={ [ 'core/italic' ] }
							/>
							<RichText
								tagName="p"
								className="iws-pillar__summary"
								value={ summary }
								onChange={ ( next ) =>
									setAttributes( { summary: next } )
								}
								placeholder={ __(
									'One line that sums up the pillar.',
									'iws-blocks'
								) }
								allowedFormats={ [ 'core/italic' ] }
							/>
						</div>
					</div>
					<div { ...innerBlocksProps } />
				</div>
			</li>
		</>
	);
}
