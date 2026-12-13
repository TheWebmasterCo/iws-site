import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaPlaceholder,
	MediaReplaceFlow,
	MediaUpload,
	MediaUploadCheck,
	BlockControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { Button, PanelBody, ToggleControl } from '@wordpress/components';
import { image } from '@wordpress/icons';

// Starting content mirrors the homepage mockup; editors can change or add blocks.
const TEMPLATE = [
	[
		'core/paragraph',
		{
			className: 'is-style-eyebrow',
			content: __(
				'Integrated Wealth Systems · Loral Langemeier',
				'iws-blocks'
			),
		},
	],
	[
		'core/heading',
		{
			level: 1,
			content: __(
				'Build the financial architecture that cuts your taxes and <mark class="has-inline-color has-gold-color" style="background-color:rgba(0,0,0,0)">compounds your wealth.</mark>',
				'iws-blocks'
			),
		},
	],
	[
		'core/paragraph',
		{
			className: 'is-style-lead',
			content: __(
				'See the top obstacle stealing your income and what fixing it is worth to you today.',
				'iws-blocks'
			),
		},
	],
	[
		'core/buttons',
		{},
		[
			[
				'core/button',
				{
					text: __( 'Take the quiz', 'iws-blocks' ),
					url: '/quiz/',
				},
			],
		],
	],
];

export default function Edit( { attributes, setAttributes } ) {
	const {
		mediaId,
		mediaUrl,
		mediaAlt,
		textureId,
		textureUrl,
		showNameplate,
		nameplateName,
		nameplateRole,
		nameplateStat,
	} = attributes;

	const blockProps = useBlockProps( { className: 'iws-hero' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-hero__copy' },
		{ template: TEMPLATE }
	);

	const onSelectMedia = ( media ) =>
		setAttributes( {
			mediaId: media.id,
			mediaUrl: media.sizes?.large?.url || media.url,
			mediaAlt: media.alt,
		} );

	return (
		<>
			{ mediaUrl && (
				<BlockControls group="other">
					<MediaReplaceFlow
						mediaId={ mediaId }
						mediaURL={ mediaUrl }
						allowedTypes={ [ 'image' ] }
						accept="image/*"
						onSelect={ onSelectMedia }
						name={ __( 'Replace portrait', 'iws-blocks' ) }
					/>
				</BlockControls>
			) }

			<InspectorControls>
				<PanelBody title={ __( 'Nameplate', 'iws-blocks' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show nameplate on portrait',
							'iws-blocks'
						) }
						checked={ showNameplate }
						onChange={ ( next ) =>
							setAttributes( { showNameplate: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Background texture', 'iws-blocks' ) }
					initialOpen={ false }
				>
					<p>
						{ __(
							'Optional photo that fades in behind the right side.',
							'iws-blocks'
						) }
					</p>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							value={ textureId }
							onSelect={ ( media ) =>
								setAttributes( {
									textureId: media.id,
									textureUrl:
										media.sizes?.large?.url || media.url,
								} )
							}
							render={ ( { open } ) => (
								<Button variant="secondary" onClick={ open }>
									{ textureId
										? __( 'Replace texture', 'iws-blocks' )
										: __( 'Choose texture', 'iws-blocks' ) }
								</Button>
							) }
						/>
					</MediaUploadCheck>
					{ textureId && (
						<Button
							variant="link"
							isDestructive
							onClick={ () =>
								setAttributes( {
									textureId: undefined,
									textureUrl: '',
								} )
							}
						>
							{ __( 'Remove texture', 'iws-blocks' ) }
						</Button>
					) }
				</PanelBody>
			</InspectorControls>

			<section { ...blockProps }>
				{ textureUrl && (
					<div
						className="iws-hero__texture"
						style={ { backgroundImage: `url(${ textureUrl })` } }
						aria-hidden="true"
					/>
				) }
				<div className="iws-hero__inner">
					<div { ...innerBlocksProps } />
					<div className="iws-hero__media">
						{ mediaUrl ? (
							<img
								className="iws-hero__portrait"
								src={ mediaUrl }
								alt={ mediaAlt }
							/>
						) : (
							<MediaPlaceholder
								icon={ image }
								labels={ {
									title: __( 'Portrait', 'iws-blocks' ),
									instructions: __(
										'Use a cut-out PNG or WebP with a transparent background.',
										'iws-blocks'
									),
								} }
								allowedTypes={ [ 'image' ] }
								accept="image/*"
								onSelect={ onSelectMedia }
							/>
						) }
						{ showNameplate && (
							<div className="iws-hero__nameplate">
								<RichText
									tagName="b"
									className="iws-hero__name"
									value={ nameplateName }
									onChange={ ( next ) =>
										setAttributes( { nameplateName: next } )
									}
									placeholder={ __(
										'Loral Langemeier',
										'iws-blocks'
									) }
									allowedFormats={ [] }
								/>
								<RichText
									tagName="span"
									className="iws-hero__role"
									value={ nameplateRole }
									onChange={ ( next ) =>
										setAttributes( { nameplateRole: next } )
									}
									placeholder={ __(
										'Bestselling Author · Speaker',
										'iws-blocks'
									) }
									allowedFormats={ [] }
								/>
								<RichText
									tagName="span"
									className="iws-hero__stat"
									value={ nameplateStat }
									onChange={ ( next ) =>
										setAttributes( { nameplateStat: next } )
									}
									placeholder={ __(
										'10,000+ millionaires created',
										'iws-blocks'
									) }
									allowedFormats={ [ 'core/bold' ] }
								/>
							</div>
						) }
					</div>
				</div>
			</section>
		</>
	);
}
