import { __, sprintf } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	Notice,
	PanelBody,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';

export default function Edit( { attributes, setAttributes } ) {
	const { fallbackRating, fallbackCount, fallbackUrl, linkToReviews } =
		attributes;

	// The live value is readable here only for administrators; others see the fallback.
	const live = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecord( 'root', 'site' )
				?.iws_blocks_google_rating,
		[]
	);
	const hasLive = !! live?.rating;
	const rating = hasLive ? live.rating : fallbackRating;
	const count = hasLive ? live.count : fallbackCount;

	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Google rating', 'iws-blocks' ) }>
					{ hasLive ? (
						<Notice status="success" isDismissible={ false }>
							{ __(
								'Showing the live value from Google, refreshed daily.',
								'iws-blocks'
							) }
						</Notice>
					) : (
						<Notice status="info" isDismissible={ false }>
							{ __(
								'No live value yet. The fallback below is shown until Google is connected.',
								'iws-blocks'
							) }{ ' ' }
							<ExternalLink href="options-general.php?page=iws-reviews">
								{ __( 'Settings → IWS Reviews', 'iws-blocks' ) }
							</ExternalLink>
						</Notice>
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Link to the Google reviews',
							'iws-blocks'
						) }
						checked={ linkToReviews }
						onChange={ ( next ) =>
							setAttributes( { linkToReviews: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Fallback values', 'iws-blocks' ) }
					initialOpen={ ! hasLive }
				>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="number"
						step="0.1"
						min="1"
						max="5"
						label={ __( 'Rating', 'iws-blocks' ) }
						value={ fallbackRating }
						onChange={ ( next ) =>
							setAttributes( {
								fallbackRating: parseFloat( next ) || 0,
							} )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="number"
						min="0"
						label={ __( 'Review count', 'iws-blocks' ) }
						value={ fallbackCount }
						onChange={ ( next ) =>
							setAttributes( {
								fallbackCount: parseInt( next, 10 ) || 0,
							} )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="url"
						label={ __( 'Reviews link', 'iws-blocks' ) }
						value={ fallbackUrl }
						onChange={ ( next ) =>
							setAttributes( { fallbackUrl: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<span className="iws-review">
					<span className="iws-review__g" aria-hidden="true" />
					<span
						className="iws-review__stars"
						style={ { '--iws-rating': rating } }
						aria-hidden="true"
					/>
					<strong className="iws-review__rating">
						{ Number( rating ).toFixed( 1 ) }
					</strong>
					<span className="iws-review__count">
						{ sprintf(
							/* translators: %s: number of reviews. */
							__( 'from %s reviews', 'iws-blocks' ),
							Number( count ).toLocaleString()
						) }
					</span>
					<span className="iws-review__source GMP-attribution">
						Google Maps
					</span>
				</span>
			</div>
		</>
	);
}
