import { __ } from '@wordpress/i18n';
import { RichText, useBlockProps } from '@wordpress/block-editor';

export default function Edit( { attributes, setAttributes } ) {
	const { value, label } = attributes;
	const blockProps = useBlockProps( { className: 'iws-stat' } );

	return (
		<div { ...blockProps }>
			<RichText
				tagName="strong"
				className="iws-stat__value"
				value={ value }
				onChange={ ( next ) => setAttributes( { value: next } ) }
				placeholder={ __( '10,000+', 'iws-blocks' ) }
				allowedFormats={ [] }
			/>
			<RichText
				tagName="span"
				className="iws-stat__label"
				value={ label }
				onChange={ ( next ) => setAttributes( { label: next } ) }
				placeholder={ __( 'millionaires created', 'iws-blocks' ) }
				allowedFormats={ [ 'core/italic', 'core/link' ] }
			/>
		</div>
	);
}
