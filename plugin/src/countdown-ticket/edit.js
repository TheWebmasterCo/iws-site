import { __, _n, sprintf } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	SelectControl,
	TextareaControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

function daysLeft( deadline ) {
	if ( ! deadline ) {
		return null;
	}
	const ms = new Date( deadline ) - Date.now();
	return ms <= 0 ? 0 : Math.ceil( ms / 86400000 );
}

export default function Edit( { attributes, setAttributes } ) {
	const {
		eyebrow,
		amount,
		amountLabel,
		facts,
		deadline,
		closedText,
		linkText,
		linkUrl,
		linkNewTab,
		kind,
		eventName,
		eventDescription,
		eventOnlineUrl,
		eventPlace,
	} = attributes;
	const days = daysLeft( deadline );
	const eventReady =
		kind !== 'event' ||
		( eventName && deadline && ( eventOnlineUrl || eventPlace ) );
	const blockProps = useBlockProps( { className: 'iws-ticket' } );

	const updateFact = ( i, key, value ) =>
		setAttributes( {
			facts: facts.map( ( f, j ) =>
				j === i ? { ...f, [ key ]: value } : f
			),
		} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Deadline', 'iws-blocks' ) }>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="datetime-local"
						label={ __(
							'Deadline (site time zone)',
							'iws-blocks'
						) }
						value={ deadline }
						onChange={ ( next ) =>
							setAttributes( { deadline: next } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Text after the deadline', 'iws-blocks' ) }
						value={ closedText }
						onChange={ ( next ) =>
							setAttributes( { closedText: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Link', 'iws-blocks' ) }
					initialOpen={ false }
				>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Link text', 'iws-blocks' ) }
						help={ __(
							'Optional last line, e.g. "Full details and FAQ". Shown only with a link address.',
							'iws-blocks'
						) }
						value={ linkText }
						onChange={ ( next ) =>
							setAttributes( { linkText: next } )
						}
					/>
					<TextControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						type="url"
						label={ __( 'Link address', 'iws-blocks' ) }
						value={ linkUrl }
						onChange={ ( next ) =>
							setAttributes( { linkUrl: next } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Open in new tab', 'iws-blocks' ) }
						checked={ linkNewTab }
						onChange={ ( next ) =>
							setAttributes( { linkNewTab: next } )
						}
					/>
				</PanelBody>
				<PanelBody
					title={ __( 'Details', 'iws-blocks' ) }
					initialOpen={ false }
				>
					{ facts.map( ( fact, i ) => (
						<div key={ i } style={ { marginBottom: 12 } }>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Label', 'iws-blocks' ) }
								value={ fact.label }
								onChange={ ( v ) =>
									updateFact( i, 'label', v )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Value', 'iws-blocks' ) }
								value={ fact.value }
								onChange={ ( v ) =>
									updateFact( i, 'value', v )
								}
							/>
							<Button
								variant="link"
								isDestructive
								onClick={ () =>
									setAttributes( {
										facts: facts.filter(
											( f, j ) => j !== i
										),
									} )
								}
							>
								{ __( 'Remove', 'iws-blocks' ) }
							</Button>
						</div>
					) ) }
					<Button
						variant="secondary"
						onClick={ () =>
							setAttributes( {
								facts: [ ...facts, { label: '', value: '' } ],
							} )
						}
					>
						{ __( 'Add detail', 'iws-blocks' ) }
					</Button>
				</PanelBody>
				<PanelBody
					title={ __( 'Search and AI visibility', 'iws-blocks' ) }
					initialOpen={ ! eventReady }
				>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'This ticket is for', 'iws-blocks' ) }
						value={ kind }
						options={ [
							{
								label: __(
									'A deadline (no schema)',
									'iws-blocks'
								),
								value: 'deadline',
							},
							{
								label: __(
									'An event (Event schema)',
									'iws-blocks'
								),
								value: 'event',
							},
						] }
						onChange={ ( next ) => setAttributes( { kind: next } ) }
					/>
					{ kind === 'event' && (
						<>
							{ ! eventReady && (
								<Notice
									status="warning"
									isDismissible={ false }
								>
									{ __(
										'Events need a name, the deadline as start time, and an online link or a place.',
										'iws-blocks'
									) }
								</Notice>
							) }
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Event name', 'iws-blocks' ) }
								value={ eventName }
								onChange={ ( next ) =>
									setAttributes( { eventName: next } )
								}
							/>
							<TextareaControl
								__nextHasNoMarginBottom
								label={ __( 'Description', 'iws-blocks' ) }
								value={ eventDescription }
								onChange={ ( next ) =>
									setAttributes( { eventDescription: next } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								type="url"
								label={ __(
									'Online event link',
									'iws-blocks'
								) }
								value={ eventOnlineUrl }
								onChange={ ( next ) =>
									setAttributes( { eventOnlineUrl: next } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Or venue address', 'iws-blocks' ) }
								value={ eventPlace }
								onChange={ ( next ) =>
									setAttributes( { eventPlace: next } )
								}
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="iws-ticket__main">
					<div className="iws-ticket__top">
						<RichText
							tagName="p"
							className="iws-ticket__eyebrow"
							value={ eyebrow }
							onChange={ ( v ) =>
								setAttributes( { eyebrow: v } )
							}
							placeholder={ __( 'Label', 'iws-blocks' ) }
							allowedFormats={ [] }
						/>
						<RichText
							tagName="p"
							className="iws-ticket__amount"
							value={ amount }
							onChange={ ( v ) => setAttributes( { amount: v } ) }
							placeholder="$1,000"
							allowedFormats={ [] }
						/>
						<RichText
							tagName="p"
							className="iws-ticket__amount-label"
							value={ amountLabel }
							onChange={ ( v ) =>
								setAttributes( { amountLabel: v } )
							}
							placeholder={ __( 'What it is', 'iws-blocks' ) }
							allowedFormats={ [] }
						/>
					</div>
					{ facts.length > 0 && (
						<dl className="iws-ticket__facts">
							{ facts.map( ( f, i ) => (
								<div key={ i }>
									<dt>{ f.label }</dt>
									<dd>{ f.value }</dd>
								</div>
							) ) }
						</dl>
					) }
				</div>
				<div className="iws-ticket__stub">
					{ days === null && (
						<span>{ __( 'Set a deadline', 'iws-blocks' ) }</span>
					) }
					{ days === 0 && (
						<strong className="iws-ticket__closed">
							{ closedText }
						</strong>
					) }
					{ days > 0 && (
						<span className="iws-ticket__open">
							<strong className="iws-ticket__days">
								{ days }
							</strong>
							<span className="iws-ticket__unit">
								{ _n(
									'day left',
									'days left',
									days,
									'iws-blocks'
								) }
							</span>
							<span className="iws-ticket__date">
								{ sprintf(
									/* translators: %s: date. */
									__( 'Deadline %s', 'iws-blocks' ),
									new Date( deadline ).toLocaleDateString(
										undefined,
										{
											month: 'short',
											day: 'numeric',
											year: 'numeric',
										}
									)
								) }
							</span>
						</span>
					) }
				</div>
				{ linkText && (
					<span className="iws-ticket__link">
						{ linkText } <span aria-hidden="true">→</span>
					</span>
				) }
			</div>
		</>
	);
}
