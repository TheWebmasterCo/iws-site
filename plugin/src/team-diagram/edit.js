import { __, sprintf } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { Button, Flex, PanelBody, TextControl } from '@wordpress/components';
import { angles, Lines } from './geometry';

export default function Edit( { attributes, setAttributes } ) {
	const { hubTitle, hubText, caption, nodes } = attributes;
	const blockProps = useBlockProps( { className: 'iws-team' } );
	const a = angles( nodes.length );

	const update = ( i, key, value ) =>
		setAttributes( {
			nodes: nodes.map( ( n, j ) =>
				j === i ? { ...n, [ key ]: value } : n
			),
		} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Specialists (3–6)', 'iws-blocks' ) }>
					{ nodes.map( ( node, i ) => (
						<div key={ i } className="iws-team__edit-row">
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ sprintf(
									/* translators: %d: position. */
									__( 'Specialist %d', 'iws-blocks' ),
									i + 1
								) }
								value={ node.title }
								onChange={ ( v ) => update( i, 'title', v ) }
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'What they do', 'iws-blocks' ) }
								value={ node.sub }
								onChange={ ( v ) => update( i, 'sub', v ) }
							/>
							<Button
								variant="link"
								isDestructive
								disabled={ nodes.length <= 3 }
								onClick={ () =>
									setAttributes( {
										nodes: nodes.filter(
											( n, j ) => j !== i
										),
									} )
								}
							>
								{ __( 'Remove', 'iws-blocks' ) }
							</Button>
						</div>
					) ) }
					<Flex>
						<Button
							variant="secondary"
							disabled={ nodes.length >= 6 }
							onClick={ () =>
								setAttributes( {
									nodes: [ ...nodes, { title: '', sub: '' } ],
								} )
							}
						>
							{ __( 'Add specialist', 'iws-blocks' ) }
						</Button>
					</Flex>
				</PanelBody>
			</InspectorControls>
			<figure { ...blockProps }>
				<div className="iws-team__stage">
					<Lines count={ nodes.length } />
					<p className="iws-team__hub">
						<RichText
							tagName="strong"
							value={ hubTitle }
							onChange={ ( v ) =>
								setAttributes( { hubTitle: v } )
							}
							placeholder={ __( 'One plan', 'iws-blocks' ) }
							allowedFormats={ [] }
						/>
						<RichText
							tagName="span"
							value={ hubText }
							onChange={ ( v ) =>
								setAttributes( { hubText: v } )
							}
							placeholder={ __(
								'built before the year starts',
								'iws-blocks'
							) }
							allowedFormats={ [] }
						/>
					</p>
					<ul className="iws-team__nodes">
						{ nodes.map( ( node, i ) => (
							<li
								key={ i }
								style={ { '--iws-a': `${ a[ i ] }deg` } }
							>
								<strong>
									{ node.title ||
										__( 'Specialist', 'iws-blocks' ) }
								</strong>
								{ node.sub && <span>{ node.sub }</span> }
							</li>
						) ) }
					</ul>
				</div>
				<RichText
					tagName="figcaption"
					className="iws-team__caption"
					value={ caption }
					onChange={ ( v ) => setAttributes( { caption: v } ) }
					placeholder={ __( 'Optional caption', 'iws-blocks' ) }
				/>
			</figure>
		</>
	);
}
