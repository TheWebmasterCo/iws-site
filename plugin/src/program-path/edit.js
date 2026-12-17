import { __, sprintf } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

// Mirrors iws_blocks_program_marks() in inc/program-marks.php.
const MARKS = [
	{ value: 'tmi', label: 'The Millionaire Intensive' },
	{ value: 'big-table', label: 'The Big Table' },
	{ value: 'fast-cash', label: 'Fast Cash Coaching' },
	{ value: 'money-acceleration', label: 'Money Acceleration Coaching' },
	{ value: 'gen-w', label: 'Gen W' },
];

const FIELDS = [
	[ 'label', __( 'Small label', 'iws-blocks' ) ],
	[ 'title', __( 'Name', 'iws-blocks' ) ],
	[ 'description', __( 'One line', 'iws-blocks' ) ],
	[ 'url', __( 'Link', 'iws-blocks' ) ],
];

export default function Edit( { attributes, setAttributes, name } ) {
	const { items, destMark } = attributes;
	const blockProps = useBlockProps();

	const update = ( index, key, value ) =>
		setAttributes( {
			items: items.map( ( item, i ) =>
				i === index ? { ...item, [ key ]: value } : item
			),
		} );
	const move = ( index, by ) => {
		const next = [ ...items ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + by, 0, item );
		setAttributes( { items: next } );
	};
	const text = ( key, label, type = 'text' ) => (
		<TextControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			type={ type }
			label={ label }
			value={ attributes[ key ] }
			onChange={ ( value ) => setAttributes( { [ key ]: value } ) }
		/>
	);

	return (
		<>
			<InspectorControls>
				{ items.map( ( item, index ) => (
					<PanelBody
						key={ index }
						title={ sprintf(
							/* translators: %s: card name. */
							__( 'Card: %s', 'iws-blocks' ),
							item.title || ( index + 1 ).toString()
						) }
						initialOpen={ false }
					>
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Program mark', 'iws-blocks' ) }
							value={ item.mark || '' }
							options={ [
								{
									value: '',
									label: __( 'None', 'iws-blocks' ),
								},
								...MARKS,
							] }
							onChange={ ( value ) =>
								update( index, 'mark', value )
							}
						/>
						{ FIELDS.map( ( [ key, label ] ) => (
							<TextControl
								key={ key }
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								type={ 'url' === key ? 'url' : 'text' }
								label={ label }
								value={ item[ key ] || '' }
								onChange={ ( value ) =>
									update( index, key, value )
								}
							/>
						) ) }
						<div style={ { display: 'flex', gap: 8 } }>
							<Button
								variant="secondary"
								disabled={ 0 === index }
								onClick={ () => move( index, -1 ) }
							>
								{ __( 'Up', 'iws-blocks' ) }
							</Button>
							<Button
								variant="secondary"
								disabled={ index === items.length - 1 }
								onClick={ () => move( index, 1 ) }
							>
								{ __( 'Down', 'iws-blocks' ) }
							</Button>
							<Button
								variant="secondary"
								isDestructive
								onClick={ () =>
									setAttributes( {
										items: items.filter(
											( _, i ) => i !== index
										),
									} )
								}
							>
								{ __( 'Remove', 'iws-blocks' ) }
							</Button>
						</div>
					</PanelBody>
				) ) }
				<PanelBody title={ __( 'Cards', 'iws-blocks' ) }>
					<Button
						variant="primary"
						disabled={ items.length >= 6 }
						onClick={ () =>
							setAttributes( { items: [ ...items, {} ] } )
						}
					>
						{ __( 'Add a card', 'iws-blocks' ) }
					</Button>
					{ text(
						'linkText',
						__( 'Link text on cards', 'iws-blocks' )
					) }
				</PanelBody>
				<PanelBody title={ __( 'Destination', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Program mark', 'iws-blocks' ) }
						value={ destMark }
						options={ MARKS }
						onChange={ ( value ) =>
							setAttributes( { destMark: value } )
						}
					/>
					{ text( 'destLabel', __( 'Small label', 'iws-blocks' ) ) }
					{ text( 'destTitle', __( 'Name', 'iws-blocks' ) ) }
					{ text(
						'destDescription',
						__( 'One line', 'iws-blocks' )
					) }
					{ text( 'destUrl', __( 'Link', 'iws-blocks' ), 'url' ) }
					{ text( 'destLinkText', __( 'Link text', 'iws-blocks' ) ) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender block={ name } attributes={ attributes } />
			</div>
		</>
	);
}
