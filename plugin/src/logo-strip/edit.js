import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaPlaceholder,
	MediaUpload,
	MediaUploadCheck,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, PanelBody, ToggleControl } from '@wordpress/components';
import { chevronDown, chevronUp, gallery } from '@wordpress/icons';

export default function Edit( { attributes, setAttributes } ) {
	const { label, logos, monochrome } = attributes;
	const blockProps = useBlockProps( {
		className: monochrome ? 'is-monochrome' : undefined,
	} );

	const onSelect = ( media ) =>
		setAttributes( {
			logos: media.map( ( m ) => ( {
				id: m.id,
				url: m.sizes?.medium?.url || m.url,
				alt: m.alt || m.title || '',
			} ) ),
		} );

	const move = ( index, dir ) => {
		const next = [ ...logos ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + dir, 0, item );
		setAttributes( { logos: next } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Logos', 'iws-blocks' ) }>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Show in one tone', 'iws-blocks' ) }
						help={ __(
							'Recolors every logo to match the background.',
							'iws-blocks'
						) }
						checked={ monochrome }
						onChange={ ( next ) =>
							setAttributes( { monochrome: next } )
						}
					/>
					{ logos.map( ( logo, i ) => (
						<div key={ logo.id } className="iws-logo-strip__row">
							<img src={ logo.url } alt="" />
							<Button
								size="small"
								icon={ chevronUp }
								label={ __( 'Move up', 'iws-blocks' ) }
								disabled={ i === 0 }
								onClick={ () => move( i, -1 ) }
							/>
							<Button
								size="small"
								icon={ chevronDown }
								label={ __( 'Move down', 'iws-blocks' ) }
								disabled={ i === logos.length - 1 }
								onClick={ () => move( i, 1 ) }
							/>
						</div>
					) ) }
					{ logos.length > 0 && (
						<MediaUploadCheck>
							<MediaUpload
								multiple
								gallery
								allowedTypes={ [ 'image' ] }
								value={ logos.map( ( l ) => l.id ) }
								onSelect={ onSelect }
								render={ ( { open } ) => (
									<Button
										variant="secondary"
										onClick={ open }
									>
										{ __( 'Edit logos', 'iws-blocks' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<RichText
					tagName="span"
					className="iws-logo-strip__label"
					value={ label }
					onChange={ ( next ) => setAttributes( { label: next } ) }
					placeholder={ __( 'As seen on', 'iws-blocks' ) }
					allowedFormats={ [] }
				/>
				{ logos.length ? (
					<ul className="iws-logo-strip__list">
						{ logos.map( ( logo ) => (
							<li key={ logo.id }>
								<img src={ logo.url } alt={ logo.alt } />
							</li>
						) ) }
					</ul>
				) : (
					<MediaPlaceholder
						icon={ gallery }
						labels={ {
							title: __( 'Logos', 'iws-blocks' ),
							instructions: __(
								'Choose the press or partner logos. Transparent PNG or SVG works best.',
								'iws-blocks'
							),
						} }
						multiple
						allowedTypes={ [ 'image' ] }
						onSelect={ onSelect }
					/>
				) }
			</div>
		</>
	);
}
