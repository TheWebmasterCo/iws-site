import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	ExternalLink,
	PanelBody,
	RangeControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes, name } ) {
	const {
		buttonText,
		heading,
		nextLabel,
		liveLabel,
		count,
		showMembers,
		moreText,
		moreUrl,
	} = attributes;
	const blockProps = useBlockProps();
	const text = ( key, label, value ) => (
		<TextControl
			__nextHasNoMarginBottom
			__next40pxDefaultSize
			label={ label }
			value={ value }
			onChange={ ( v ) => setAttributes( { [ key ]: v } ) }
		/>
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Calendar strip', 'iws-blocks' ) }>
					{ text(
						'buttonText',
						__( 'Button', 'iws-blocks' ),
						buttonText
					) }
					{ text(
						'heading',
						__( 'List heading', 'iws-blocks' ),
						heading
					) }
					{ text(
						'nextLabel',
						__( 'Label before the next event', 'iws-blocks' ),
						nextLabel
					) }
					{ text(
						'liveLabel',
						__( 'Label while an event is on', 'iws-blocks' ),
						liveLabel
					) }
					<RangeControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Most events in the list', 'iws-blocks' ) }
						min={ 2 }
						max={ 10 }
						value={ count }
						onChange={ ( v ) => setAttributes( { count: v } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'List members-only sessions (tagged Members)',
							'iws-blocks'
						) }
						checked={ showMembers }
						onChange={ ( v ) =>
							setAttributes( { showMembers: v } )
						}
					/>
					{ text(
						'moreText',
						__( 'Calendar link text', 'iws-blocks' ),
						moreText
					) }
					{ text(
						'moreUrl',
						__( 'Calendar link', 'iws-blocks' ),
						moreUrl
					) }
					<ExternalLink href="options-general.php?page=iws-events">
						{ __( 'Settings → IWS Events', 'iws-blocks' ) }
					</ExternalLink>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<ServerSideRender block={ name } attributes={ attributes } />
			</div>
		</>
	);
}
