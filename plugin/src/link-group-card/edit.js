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
import { useEntityRecords } from '@wordpress/core-data';
import {
	chevronDown,
	chevronUp,
	link as linkIcon,
	plus,
	trash,
} from '@wordpress/icons';

const GOALS = [
	{ label: __( 'Typed links (set below)', 'iws-blocks' ), value: '' },
	{ label: __( 'Programs: Make money', 'iws-blocks' ), value: 'make' },
	{ label: __( 'Programs: Keep money', 'iws-blocks' ), value: 'keep' },
	{ label: __( 'Programs: Invest money', 'iws-blocks' ), value: 'invest' },
	{ label: __( 'Programs: Do it with a team', 'iws-blocks' ), value: 'team' },
];

/**
 * Programs with a goal, in their set order, with their page links: the same
 * list render.php builds.
 *
 * @param {string} goal Goal slug, or '' for typed links.
 * @return {{links: Object[], isResolving: boolean}} Links for the preview.
 */
function useProgramLinks( goal ) {
	const { records: programs, isResolving } = useEntityRecords(
		'postType',
		'iws_program',
		{
			per_page: 100,
			status: 'publish',
			orderby: 'menu_order',
			order: 'asc',
			context: 'edit',
		},
		{ enabled: !! goal }
	);
	const matching = ( programs || [] ).filter(
		( p ) => p.meta?.iws_goal === goal && p.meta?.iws_page
	);
	const { records: pages } = useEntityRecords(
		'postType',
		'page',
		{
			include: matching.map( ( p ) => p.meta.iws_page ),
			status: 'publish',
			per_page: 100,
			_fields: 'id,link',
		},
		{ enabled: matching.length > 0 }
	);
	const links = matching
		.map( ( p ) => ( {
			label: p.title?.raw || p.title?.rendered || '',
			description: p.meta.iws_summary || '',
			url: ( pages || [] ).find( ( pg ) => pg.id === p.meta.iws_page )
				?.link,
		} ) )
		.filter( ( l ) => l.url );
	return { links, isResolving };
}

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
					icon={ linkIcon }
					label={ link.url || __( 'Set link', 'iws-blocks' ) }
					isPressed={ !! link.url }
					onClick={ () => setEditing( ! editing ) }
				/>
				<Button
					size="small"
					icon={ chevronUp }
					label={ __( 'Move up', 'iws-blocks' ) }
					disabled={ isFirst }
					onClick={ () => onMove( -1 ) }
				/>
				<Button
					size="small"
					icon={ chevronDown }
					label={ __( 'Move down', 'iws-blocks' ) }
					disabled={ isLast }
					onClick={ () => onMove( 1 ) }
				/>
				<Button
					size="small"
					icon={ trash }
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

function ProgramList( { links, isResolving } ) {
	if ( ! links.length ) {
		return (
			<p className="iws-links__empty">
				{ isResolving
					? __( 'Loading programs…', 'iws-blocks' )
					: __(
							'No published programs with this goal and a program page yet. The card stays hidden on the site until there is one.',
							'iws-blocks'
						) }
			</p>
		);
	}
	return (
		<ul className="iws-links__list">
			{ links.map( ( link ) => (
				<li className="iws-links__item" key={ link.url }>
					<span className="iws-links__a">
						<strong>{ link.label }</strong>
						{ link.description && (
							<small>{ link.description }</small>
						) }
					</span>
				</li>
			) ) }
		</ul>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const { heading, headingLevel, links, goal } = attributes;
	const program = useProgramLinks( goal );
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
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Links come from', 'iws-blocks' ) }
						help={ __(
							'Programs keeps names and descriptions in step with the Programs list (wp-admin → Programs): each program with this goal and a published page, in its set order.',
							'iws-blocks'
						) }
						value={ goal }
						options={ GOALS }
						onChange={ ( next ) => setAttributes( { goal: next } ) }
					/>
					{ ! goal && (
						<p>
							{ __(
								'Edit text directly in the card. Use the link icon on each row to set where it goes.',
								'iws-blocks'
							) }
						</p>
					) }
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
				{ goal ? (
					<ProgramList { ...program } />
				) : (
					<>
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
							icon={ plus }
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
					</>
				) }
			</section>
		</>
	);
}
