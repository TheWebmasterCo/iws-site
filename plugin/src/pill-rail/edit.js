import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { FormTokenField, PanelBody, TextControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { items, label } = attributes;
	const blockProps = useBlockProps( { className: 'iws-pills' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Pills', 'iws-blocks' ) }>
					<FormTokenField
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Items', 'iws-blocks' ) }
						value={ items }
						onChange={ ( next ) =>
							setAttributes( {
								items: next.map( ( t ) =>
									typeof t === 'string' ? t : t.value
								),
							} )
						}
						__experimentalShowHowTo
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __(
							'List name for screen readers',
							'iws-blocks'
						) }
						help={ __(
							'e.g. "Asset classes members invest in".',
							'iws-blocks'
						) }
						value={ label }
						onChange={ ( next ) =>
							setAttributes( { label: next } )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<ul { ...blockProps }>
				{ items.length ? (
					items.map( ( item ) => <li key={ item }>{ item }</li> )
				) : (
					<li className="is-placeholder">
						{ __( 'Add pills in the sidebar', 'iws-blocks' ) }
					</li>
				) }
			</ul>
		</>
	);
}
