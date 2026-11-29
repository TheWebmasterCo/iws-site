import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

const YOUTUBE =
	/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;
const VIMEO = /vimeo\.com\/(?:video\/)?(\d+)/;

function parse( url = '' ) {
	const yt = url.match( YOUTUBE );
	if ( yt ) {
		return { provider: 'youtube', id: yt[ 1 ] };
	}
	const vm = url.match( VIMEO );
	if ( vm ) {
		return { provider: 'vimeo', id: vm[ 1 ] };
	}
	return null;
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		url,
		title,
		description,
		uploadDate,
		duration,
		kicker,
		chip,
		posterId,
		posterUrl,
		framed,
	} = attributes;
	const video = parse( url );
	const searchReady = !! ( video && title && uploadDate );
	const fallback =
		video?.provider === 'youtube'
			? `https://i.ytimg.com/vi/${ video.id }/hqdefault.jpg`
			: '';
	const poster = posterUrl || fallback;

	const blockProps = useBlockProps( {
		className: framed ? 'is-framed' : undefined,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Video', 'iws-blocks' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'YouTube or Vimeo URL', 'iws-blocks' ) }
						value={ url }
						onChange={ ( next ) => setAttributes( { url: next } ) }
					/>
					{ url && ! video && (
						<Notice status="warning" isDismissible={ false }>
							{ __(
								'That URL is not a YouTube or Vimeo link.',
								'iws-blocks'
							) }
						</Notice>
					) }
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'Title (screen readers and caption)',
							'iws-blocks'
						) }
						value={ title }
						onChange={ ( next ) =>
							setAttributes( { title: next } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Kicker above title', 'iws-blocks' ) }
						value={ kicker }
						onChange={ ( next ) =>
							setAttributes( { kicker: next } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Corner chip text', 'iws-blocks' ) }
						help={ __(
							'Optional, e.g. "Members share their deals".',
							'iws-blocks'
						) }
						value={ chip }
						onChange={ ( next ) => setAttributes( { chip: next } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Gold offset frame', 'iws-blocks' ) }
						checked={ framed }
						onChange={ ( next ) =>
							setAttributes( { framed: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Search and AI visibility', 'iws-blocks' ) }
					initialOpen={ ! searchReady }
				>
					<Notice
						status={ searchReady ? 'success' : 'warning' }
						isDismissible={ false }
					>
						{ searchReady
							? __(
									'This video is described to search engines (VideoObject schema).',
									'iws-blocks'
								)
							: __(
									'The player loads only on click, so search engines see this video only through its schema. Add a title and upload date.',
									'iws-blocks'
								) }
					</Notice>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="date"
						label={ __( 'Upload date', 'iws-blocks' ) }
						help={ __(
							'When the video was published on YouTube or Vimeo.',
							'iws-blocks'
						) }
						value={ uploadDate }
						onChange={ ( next ) =>
							setAttributes( { uploadDate: next } )
						}
					/>
					<TextareaControl
						__nextHasNoMarginBottom
						label={ __( 'Description', 'iws-blocks' ) }
						help={ __(
							'One or two sentences on what the video covers.',
							'iws-blocks'
						) }
						value={ description }
						onChange={ ( next ) =>
							setAttributes( { description: next } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Length', 'iws-blocks' ) }
						help={ __(
							'm:ss or h:mm:ss, e.g. 3:20',
							'iws-blocks'
						) }
						value={ duration }
						onChange={ ( next ) =>
							setAttributes( { duration: next } )
						}
					/>
				</PanelBody>
				<PanelBody title={ __( 'Poster image', 'iws-blocks' ) }>
					<MediaUploadCheck>
						<MediaUpload
							allowedTypes={ [ 'image' ] }
							value={ posterId }
							onSelect={ ( media ) =>
								setAttributes( {
									posterId: media.id,
									posterUrl:
										media.sizes?.large?.url || media.url,
								} )
							}
							render={ ( { open } ) => (
								<Button variant="secondary" onClick={ open }>
									{ posterId
										? __( 'Replace poster', 'iws-blocks' )
										: __( 'Choose poster', 'iws-blocks' ) }
								</Button>
							) }
						/>
					</MediaUploadCheck>
					{ posterId && (
						<Button
							variant="link"
							isDestructive
							onClick={ () =>
								setAttributes( {
									posterId: undefined,
									posterUrl: '',
								} )
							}
						>
							{ __( 'Remove poster', 'iws-blocks' ) }
						</Button>
					) }
					{ video?.provider === 'vimeo' && ! posterId && (
						<Notice status="info" isDismissible={ false }>
							{ __(
								'Vimeo needs a chosen poster image.',
								'iws-blocks'
							) }
						</Notice>
					) }
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<div className="iws-video__stage">
					<div className="iws-video__facade">
						{ poster ? (
							<img
								className="iws-video__poster"
								src={ poster }
								alt=""
							/>
						) : (
							<span className="iws-video__empty">
								{ __(
									'Add a video URL in the sidebar',
									'iws-blocks'
								) }
							</span>
						) }
						<span className="iws-video__play" aria-hidden="true" />
						{ ( kicker || title ) && (
							<span className="iws-video__cap">
								{ kicker && (
									<span className="iws-video__kicker">
										{ kicker }
									</span>
								) }
								{ title && <b>{ title }</b> }
							</span>
						) }
					</div>
					{ chip && (
						<span className="iws-video__chip">
							<i aria-hidden="true" />
							{ chip }
						</span>
					) }
				</div>
			</div>
		</>
	);
}
