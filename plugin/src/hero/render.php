<?php
/**
 * Hero block: server render. Inner blocks (copy) arrive in $content.
 *
 * @package IWS_Blocks
 *
 * @var array  $attributes Block attributes.
 * @var string $content    Rendered inner blocks.
 */

defined( 'ABSPATH' ) || exit;

$iws_media_id   = (int) ( $attributes['mediaId'] ?? 0 );
$iws_texture_id = (int) ( $attributes['textureId'] ?? 0 );
$iws_name       = $attributes['nameplateName'] ?? '';
$iws_role       = $attributes['nameplateRole'] ?? '';
$iws_stat       = $attributes['nameplateStat'] ?? '';
$iws_nameplate  = ! empty( $attributes['showNameplate'] ) && ( $iws_name || $iws_role || $iws_stat );

$iws_texture_url = $iws_texture_id ? wp_get_attachment_image_url( $iws_texture_id, 'large' ) : '';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'iws-hero' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core escapes wrapper attributes. ?>>
	<?php if ( $iws_texture_url ) : ?>
		<div class="iws-hero__texture" style="background-image:url('<?php echo esc_url( $iws_texture_url ); ?>')" aria-hidden="true"></div>
	<?php endif; ?>
	<div class="iws-hero__inner">
		<div class="iws-hero__copy">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered inner blocks. ?>
		</div>
		<?php if ( $iws_media_id || $iws_nameplate ) : ?>
			<div class="iws-hero__media">
				<?php
				if ( $iws_media_id ) {
					// Above the fold: load eagerly with high priority (LCP image).
					echo wp_get_attachment_image(
						$iws_media_id,
						'large',
						false,
						array(
							'class'         => 'iws-hero__portrait',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
							'sizes'         => '(max-width: 600px) 320px, (max-width: 860px) 340px, 540px',
						)
					);
				}
				?>
				<?php if ( $iws_nameplate ) : ?>
					<div class="iws-hero__nameplate">
						<?php if ( $iws_name ) : ?>
							<b class="iws-hero__name"><?php echo wp_kses_post( $iws_name ); ?></b>
						<?php endif; ?>
						<?php if ( $iws_role ) : ?>
							<span class="iws-hero__role"><?php echo wp_kses_post( $iws_role ); ?></span>
						<?php endif; ?>
						<?php if ( $iws_stat ) : ?>
							<span class="iws-hero__stat"><?php echo wp_kses_post( $iws_stat ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
