import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import {
	Notice,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
} from '@wordpress/components';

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
		{ level: 3, placeholder: __( 'Program name', 'iws-blocks' ) },
	],
	[
		'core/paragraph',
		{
			placeholder: __(
				'What it is, in one or two sentences.',
				'iws-blocks'
			),
		},
	],
	[ 'core/list', {} ],
	[ 'core/buttons', {}, [ [ 'core/button' ] ] ],
];

export default function Edit( { attributes, setAttributes } ) {
	const {
		stampTop,
		stampValue,
		stampBottom,
		stampSide,
		nextProgram,
		schemaType,
		schemaName,
		schemaDescription,
		schemaPrice,
	} = attributes;
	const schemaReady =
		schemaType === 'none' || ( schemaName && schemaDescription );

	const blockProps = useBlockProps( {
		className: `iws-split is-stamp-${ stampSide }`,
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'iws-split__copy' },
		{ template: TEMPLATE }
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Layout', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Stamp panel side', 'iws-blocks' ) }
						value={ stampSide }
						options={ [
							{
								label: __( 'Right', 'iws-blocks' ),
								value: 'right',
							},
							{
								label: __( 'Left', 'iws-blocks' ),
								value: 'left',
							},
						] }
						onChange={ ( next ) =>
							setAttributes( { stampSide: next } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Show the next date for', 'iws-blocks' ) }
						help={ __(
							'While the calendar has an upcoming date, it replaces the small top label ("Next live: Dec 3").',
							'iws-blocks'
						) }
						value={ nextProgram }
						options={ [
							{ label: __( 'Nothing', 'iws-blocks' ), value: '' },
							{
								label: 'The Millionaire Intensive',
								value: 'tmi',
							},
							{ label: 'Fast Cash Coaching', value: 'fast-cash' },
							{
								label: 'Money Acceleration Coaching',
								value: 'money-acceleration',
							},
							{ label: 'Gen W', value: 'gen-w' },
						] }
						onChange={ ( next ) =>
							setAttributes( { nextProgram: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Search and AI visibility', 'iws-blocks' ) }
					initialOpen={ schemaType !== 'none' && ! schemaReady }
				>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Describe this program to search engines as',
							'iws-blocks'
						) }
						value={ schemaType }
						options={ [
							{
								label: __(
									'Nothing (just a spotlight)',
									'iws-blocks'
								),
								value: 'none',
							},
							{
								label: __( 'A course', 'iws-blocks' ),
								value: 'Course',
							},
						] }
						onChange={ ( next ) =>
							setAttributes( { schemaType: next } )
						}
					/>
					{ schemaType !== 'none' && (
						<>
							{ ! schemaReady && (
								<Notice
									status="warning"
									isDismissible={ false }
								>
									{ __(
										'Add a name and description, or nothing is sent to search engines.',
										'iws-blocks'
									) }
								</Notice>
							) }
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Program name', 'iws-blocks' ) }
								value={ schemaName }
								onChange={ ( next ) =>
									setAttributes( { schemaName: next } )
								}
							/>
							<TextareaControl
								__nextHasNoMarginBottom
								label={ __( 'Description', 'iws-blocks' ) }
								help={ __(
									'Should match what the card says.',
									'iws-blocks'
								) }
								value={ schemaDescription }
								onChange={ ( next ) =>
									setAttributes( { schemaDescription: next } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Price in USD (0 for free)',
									'iws-blocks'
								) }
								value={ schemaPrice }
								onChange={ ( next ) =>
									setAttributes( { schemaPrice: next } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
				<div className="iws-split__stamp">
					<RichText
						tagName="span"
						className="iws-split__top"
						value={ stampTop }
						onChange={ ( next ) =>
							setAttributes( { stampTop: next } )
						}
						placeholder={ __( 'Small label', 'iws-blocks' ) }
						allowedFormats={ [] }
					/>
					<RichText
						tagName="strong"
						className="iws-split__value"
						value={ stampValue }
						onChange={ ( next ) =>
							setAttributes( { stampValue: next } )
						}
						placeholder="$0"
						allowedFormats={ [] }
					/>
					<RichText
						tagName="span"
						className="iws-split__bottom"
						value={ stampBottom }
						onChange={ ( next ) =>
							setAttributes( { stampBottom: next } )
						}
						placeholder={ __( 'Small label', 'iws-blocks' ) }
						allowedFormats={ [] }
					/>
				</div>
			</div>
		</>
	);
}
