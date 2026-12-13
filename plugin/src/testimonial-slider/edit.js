import { __, sprintf } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Disabled,
	FormTokenField,
	PanelBody,
	Placeholder,
	RangeControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import { quote } from '@wordpress/icons';

const QUERY = { per_page: 100, status: 'publish', _fields: 'id,title' };

function Empty() {
	return (
		<Placeholder
			icon={ quote }
			label={ __( 'Testimonial Slider', 'iws-blocks' ) }
			instructions={ __(
				'No stories match yet. Add them under Testimonials in the admin menu, or change the source in the block settings.',
				'iws-blocks'
			) }
		/>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { source, program, ids, max, label } = attributes;

	const { programs, testimonials } = useSelect( ( select ) => {
		const { getEntityRecords } = select( coreStore );
		return {
			programs: getEntityRecords( 'postType', 'iws_program', QUERY ),
			testimonials: getEntityRecords(
				'postType',
				'iws_testimonial',
				QUERY
			),
		};
	}, [] );

	const nameOf = ( id ) =>
		testimonials?.find( ( t ) => t.id === id )?.title?.rendered ||
		`#${ id }`;
	const idOf = ( name ) =>
		testimonials?.find( ( t ) => t.title.rendered === name )?.id;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Stories', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Show', 'iws-blocks' ) }
						value={ source }
						options={ [
							{
								label: __( 'All stories', 'iws-blocks' ),
								value: 'all',
							},
							{
								label: __(
									'Stories for one program',
									'iws-blocks'
								),
								value: 'program',
							},
							{
								label: __(
									'Hand-picked stories',
									'iws-blocks'
								),
								value: 'picked',
							},
						] }
						onChange={ ( v ) => setAttributes( { source: v } ) }
					/>
					{ 'program' === source && (
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Program', 'iws-blocks' ) }
							value={ program }
							options={ [
								{
									label: __( '— Choose —', 'iws-blocks' ),
									value: 0,
								},
								...( programs || [] ).map( ( p ) => ( {
									label: p.title.rendered,
									value: p.id,
								} ) ),
							] }
							onChange={ ( v ) =>
								setAttributes( { program: Number( v ) } )
							}
						/>
					) }
					{ 'picked' === source && (
						<FormTokenField
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Stories, in order', 'iws-blocks' ) }
							value={ ids.map( nameOf ) }
							suggestions={ ( testimonials || [] ).map(
								( t ) => t.title.rendered
							) }
							__experimentalExpandOnFocus
							onChange={ ( names ) =>
								setAttributes( {
									ids: names.map( idOf ).filter( Boolean ),
								} )
							}
						/>
					) }
					{ 'picked' !== source && (
						<RangeControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Most stories to show', 'iws-blocks' ) }
							value={ max }
							min={ 1 }
							max={ 12 }
							onChange={ ( v ) => setAttributes( { max: v } ) }
						/>
					) }
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Name for screen readers', 'iws-blocks' ) }
						help={ sprintf(
							/* translators: %s: example label. */
							__(
								'Announced when someone reaches the slider, e.g. "%s".',
								'iws-blocks'
							),
							__( 'Member stories', 'iws-blocks' )
						) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<Disabled>
					<ServerSideRender
						block="iws/testimonial-slider"
						attributes={ attributes }
						EmptyResponsePlaceholder={ Empty }
					/>
				</Disabled>
			</div>
		</>
	);
}
