import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

// Mirrors iws_blocks_program_marks() in inc/program-marks.php.
const PROGRAMS = [
	{ value: '', label: __( 'All programs', 'iws-blocks' ) },
	{ value: 'tmi', label: 'The Millionaire Intensive' },
	{ value: 'big-table', label: 'The Big Table' },
	{ value: 'fast-cash', label: 'Fast Cash Coaching' },
	{ value: 'money-acceleration', label: 'Money Acceleration Coaching' },
	{ value: 'gen-w', label: 'Gen W' },
];

const Empty = () => (
	<Notice status="info" isDismissible={ false }>
		{ __(
			'No upcoming events to show yet. Events come from the calendar feed and refresh hourly.',
			'iws-blocks'
		) }{ ' ' }
		<ExternalLink href="options-general.php?page=iws-events">
			{ __( 'Settings → IWS Events', 'iws-blocks' ) }
		</ExternalLink>
	</Notice>
);

export default function Edit( { attributes, setAttributes, name } ) {
	const {
		layout,
		count,
		program,
		showMembers,
		lineLabel,
		moreText,
		moreUrl,
	} = attributes;
	const blockProps = useBlockProps();
	const isLine = 'line' === layout;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Events', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Show as', 'iws-blocks' ) }
						value={ layout }
						options={ [
							{
								value: 'cards',
								label: __( 'Cards', 'iws-blocks' ),
							},
							{
								value: 'line',
								label: __(
									'One line: the next date',
									'iws-blocks'
								),
							},
						] }
						onChange={ ( next ) =>
							setAttributes( { layout: next } )
						}
					/>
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
					{ ! isLine && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'How many', 'iws-blocks' ) }
							value={ count }
							min={ 1 }
							max={ 8 }
							onChange={ ( next ) =>
								setAttributes( { count: next } )
							}
						/>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Include members-only events',
							'iws-blocks'
						) }
						checked={ showMembers }
						onChange={ ( next ) =>
							setAttributes( { showMembers: next } )
						}
					/>
					{ isLine ? (
						<TextControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Label', 'iws-blocks' ) }
							value={ lineLabel }
							onChange={ ( next ) =>
								setAttributes( { lineLabel: next } )
							}
						/>
					) : (
						<>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Calendar link text',
									'iws-blocks'
								) }
								value={ moreText }
								onChange={ ( next ) =>
									setAttributes( { moreText: next } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								type="url"
								label={ __( 'Calendar link', 'iws-blocks' ) }
								value={ moreUrl }
								onChange={ ( next ) =>
									setAttributes( { moreUrl: next } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender
					block={ name }
					attributes={ attributes }
					EmptyResponsePlaceholder={ Empty }
				/>
			</div>
		</>
	);
}
