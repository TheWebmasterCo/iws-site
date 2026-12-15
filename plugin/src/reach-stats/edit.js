import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import { Notice } from '@wordpress/components';

export default function Edit( { attributes } ) {
	return (
		<div { ...useBlockProps() }>
			<Notice status="info" isDismissible={ false }>
				{ __(
					'Figures come from Settings → IWS Reach. Update them there; every Reach Stats block on the site changes together.',
					'iws-blocks'
				) }
			</Notice>
			<ServerSideRender
				block="iws/reach-stats"
				attributes={ attributes }
				EmptyResponsePlaceholder={ () => (
					<p>
						{ __(
							'No figures yet: add them under Settings → IWS Reach.',
							'iws-blocks'
						) }
					</p>
				) }
			/>
		</div>
	);
}
