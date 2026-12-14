import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	URLInput,
	useBlockProps,
} from '@wordpress/block-editor';
import { Notice, PanelBody, ToggleControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { label, description, url, opensInNewTab } = attributes;
	const blockProps = useBlockProps( { className: 'iws-menu-link' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Link', 'iws-blocks' ) }>
					<URLInput
						__nextHasNoMarginBottom
						label={ __( 'URL', 'iws-blocks' ) }
						value={ url }
						onChange={ ( value ) =>
							setAttributes( { url: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Open in a new tab', 'iws-blocks' ) }
						checked={ opensInNewTab }
						onChange={ ( value ) =>
							setAttributes( { opensInNewTab: value } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<RichText
					tagName="span"
					className="iws-menu-link__label"
					value={ label }
					onChange={ ( value ) => setAttributes( { label: value } ) }
					placeholder={ __( 'Link text', 'iws-blocks' ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					disableLineBreaks
				/>
				<RichText
					tagName="span"
					className="iws-menu-link__desc"
					value={ description }
					onChange={ ( value ) =>
						setAttributes( { description: value } )
					}
					placeholder={ __( 'Description (optional)', 'iws-blocks' ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
					disableLineBreaks
				/>
				{ ! url && (
					<Notice status="warning" isDismissible={ false }>
						{ __(
							'Add a URL in the sidebar: links without one are not shown.',
							'iws-blocks'
						) }
					</Notice>
				) }
			</div>
		</>
	);
}
