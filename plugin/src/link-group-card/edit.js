import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	URLInput,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	Popover,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

function LinkRow( { link, onChange, onRemove, onMove, isFirst, isLast } ) {
	const [ editing, setEditing ] = useState( false );
	const [ anchor, setAnchor ] = useState();

	return (
		<li className="iws-links__item">
			<span className="iws-links__a">
				<RichText
					tagName="strong"
					value={ link.label }
					onChange={ ( label ) => onChange( { ...link, label } ) }
					placeholder={ __( 'Link text', 'iws-blocks' ) }
					allowedFormats={ [] }
				/>
				<RichText
					tagName="small"
					value={ link.description }
					onChange={ ( description ) =>
						onChange( { ...link, description } )
					}
					placeholder={ __( 'One-line description', 'iws-blocks' ) }
					allowedFormats={ [] }
				/>
			</span>
			<span className="iws-links__tools">
				<Button
					ref={ setAnchor }
					size="small"
					icon="admin-links"
					label={ link.url || __( 'Set link', 'iws-blocks' ) }
					isPressed={ !! link.url }
					onClick={ () => setEditing( ! editing ) }
				/>
				<Button
					size="small"
					icon="arrow-up-alt2"
					label={ __( 'Move up', 'iws-blocks' ) }
					disabled={ isFirst }
					onClick={ () => onMove( -1 ) }
				/>
				<Button
					size="small"
					icon="arrow-down-alt2"
					label={ __( 'Move down', 'iws-blocks' ) }
					disabled={ isLast }
					onClick={ () => onMove( 1 ) }
				/>
				<Button
					size="small"
					icon="trash"
					label={ __( 'Remove', 'iws-blocks' ) }
					onClick={ onRemove }
				/>
			</span>
			{ editing && (
				<Popover
					anchor={ anchor }
					onClose={ () => setEditing( false ) }
					placement="bottom"
				>
					<div className="iws-links__popover">
						<URLInput
							__nextHasNoMarginBottom
							label={ __( 'Link to', 'iws-blocks' ) }
							value={ link.url }
							onChange={ ( url ) => onChange( { ...link, url } ) }
						/>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __( 'Open in new tab', 'iws-blocks' ) }
							checked={ !! link.opensInNewTab }
							onChange={ ( opensInNewTab ) =>
								onChange( { ...link, opensInNewTab } )
							}
						/>
					</div>
				</Popover>
			) }
		</li>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { heading, headingLevel, links } = attributes;
	const blockProps = useBlockProps( { className: 'iws-links' } );
	const TagName = `h${ headingLevel }`;

	const update = ( index, next ) =>
		setAttributes( {
			links: links.map( ( l, i ) => ( i === index ? next : l ) ),
		} );
	const remove = ( index ) =>
		setAttributes( { links: links.filter( ( l, i ) => i !== index ) } );
	const move = ( index, dir ) => {
		const next = [ ...links ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + dir, 0, item );
		setAttributes( { links: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Links', 'iws-blocks' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Group name heading level', 'iws-blocks' ) }
						help={ __(
							'Pick the level that fits the page outline (usually one below the section heading).',
							'iws-blocks'
						) }
						value={ String( headingLevel ) }
						options={ [ 2, 3, 4 ].map( ( n ) => ( {
							label: `H${ n }`,
							value: String( n ),
						} ) ) }
						onChange={ ( next ) =>
							setAttributes( { headingLevel: Number( next ) } )
						}
					/>
					<p>
						{ __(
							'Edit text directly in the card. Use the link icon on each row to set where it goes.',
							'iws-blocks'
						) }
					</p>
				</PanelBody>
			</InspectorControls>
			<section { ...blockProps }>
				<RichText
					tagName={ TagName }
					className="iws-links__heading"
					value={ heading }
					onChange={ ( next ) => setAttributes( { heading: next } ) }
					placeholder={ __( 'Group name', 'iws-blocks' ) }
					allowedFormats={ [] }
				/>
				<ul className="iws-links__list">
					{ links.map( ( link, i ) => (
						<LinkRow
							key={ i }
							link={ link }
							onChange={ ( next ) => update( i, next ) }
							onRemove={ () => remove( i ) }
							onMove={ ( dir ) => move( i, dir ) }
							isFirst={ i === 0 }
							isLast={ i === links.length - 1 }
						/>
					) ) }
				</ul>
				<Button
					variant="secondary"
					size="small"
					icon="plus"
					onClick={ () =>
						setAttributes( {
							links: [
								...links,
								{ label: '', description: '', url: '' },
							],
						} )
					}
				>
					{ __( 'Add link', 'iws-blocks' ) }
				</Button>
			</section>
		</>
	);
}
