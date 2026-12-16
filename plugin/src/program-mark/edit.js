import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

// Mirrors iws_blocks_program_marks() in inc/program-marks.php.
const PROGRAMS = [
	{ value: 'tmi', label: 'The Millionaire Intensive' },
	{ value: 'big-table', label: 'The Big Table' },
	{ value: 'fast-cash', label: 'Fast Cash Coaching' },
	{ value: 'money-acceleration', label: 'Money Acceleration Coaching' },
	{ value: 'gen-w', label: 'Gen W' },
];

export default function Edit( { attributes, setAttributes, name } ) {
	const { program, layout, size, linkToProgram } = attributes;
	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Program mark', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Program', 'iws-blocks' ) }
						value={ program }
						options={ PROGRAMS }
						onChange={ ( next ) =>
							setAttributes( { program: next } )
						}
					/>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Show', 'iws-blocks' ) }
						value={ layout }
						options={ [
							{
								value: 'lockup',
								label: __( 'Tile and name', 'iws-blocks' ),
							},
							{
								value: 'tile',
								label: __( 'Tile only', 'iws-blocks' ),
							},
							{
								value: 'chip',
								label: __(
									'Small chip (lists, calendars)',
									'iws-blocks'
								),
							},
						] }
						onChange={ ( next ) =>
							setAttributes( { layout: next } )
						}
					/>
					{ 'chip' !== layout && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Tile size', 'iws-blocks' ) }
							value={ size }
							min={ 32 }
							max={ 160 }
							onChange={ ( next ) =>
								setAttributes( { size: next } )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Link to the program page', 'iws-blocks' ) }
						checked={ linkToProgram }
						onChange={ ( next ) =>
							setAttributes( { linkToProgram: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender block={ name } attributes={ attributes } />
			</div>
		</>
	);
}
