<?php
/**
 * Testimonial, Program and Podcast content types.
 *
 * Entered once in wp-admin and reused by blocks, so a quote or a program's name
 * and price is changed in one place. Neither has its own public page: testimonials
 * appear through the Testimonial Slider, and each program already has its own page
 * (the Program record links to it).
 *
 * Forms use the classic editor: these are short records, not layouts.
 *
 * @package IWS_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions. One place for labels, types and help text.
 *
 * @return array<string, array<string, array>>
 */
function iws_blocks_cpt_fields() {
	return array(
		'iws_testimonial' => array(
			'iws_role'     => array(
				'label' => __( 'Role or location', 'iws-blocks' ),
				'type'  => 'text',
				'help'  => __( 'Shown under the name, e.g. "Business owner, Austin TX".', 'iws-blocks' ),
			),
			'iws_quote'    => array(
				'label' => __( 'Quote', 'iws-blocks' ),
				'type'  => 'textarea',
				'help'  => __( 'Their words. Keep it to two or three sentences.', 'iws-blocks' ),
			),
			'iws_result'   => array(
				'label' => __( 'Result figure', 'iws-blocks' ),
				'type'  => 'text',
				'help'  => __( 'A specific number, e.g. "$42K saved in taxes in year one". The brand favors numbers over praise.', 'iws-blocks' ),
			),
			'iws_video'    => array(
				'label' => __( 'Video URL (optional)', 'iws-blocks' ),
				'type'  => 'url',
				'help'  => __( 'YouTube or Vimeo. Turns this into a video slide; the player loads only when clicked.', 'iws-blocks' ),
			),
			'iws_programs' => array(
				'label' => __( 'Programs', 'iws-blocks' ),
				'type'  => 'programs',
				'help'  => __( 'Lets a slider show only the stories for one program.', 'iws-blocks' ),
			),
		),
		'iws_program'     => array(
			'iws_summary' => array(
				'label' => __( 'One-line description', 'iws-blocks' ),
				'type'  => 'text',
				'help'  => __( 'Shown under the program name in menus and link lists.', 'iws-blocks' ),
			),
			'iws_goal'    => array(
				'label'   => __( 'Goal', 'iws-blocks' ),
				'type'    => 'select',
				'options' => array(
					''       => __( '— Choose —', 'iws-blocks' ),
					'make'   => __( 'Make money', 'iws-blocks' ),
					'keep'   => __( 'Keep money', 'iws-blocks' ),
					'invest' => __( 'Invest money', 'iws-blocks' ),
					'team'   => __( 'Do it with a team', 'iws-blocks' ),
				),
			),
			'iws_price'   => array(
				'label' => __( 'Price', 'iws-blocks' ),
				'type'  => 'text',
				'help'  => __( 'e.g. "$997" or "Free".', 'iws-blocks' ),
			),
			'iws_page'    => array(
				'label' => __( 'Program page', 'iws-blocks' ),
				'type'  => 'page',
				'help'  => __( 'The page that describes this program.', 'iws-blocks' ),
			),
		),
	);
}

/**
 * Register both types and their fields.
 */
function iws_blocks_register_post_types() {
	$common = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'query_var'           => false,
		'map_meta_cap'        => true,
		'capability_type'     => 'post',
	);

	register_post_type(
		'iws_testimonial',
		$common + array(
			'labels'        => array(
				'name'               => __( 'Testimonials', 'iws-blocks' ),
				'singular_name'      => __( 'Testimonial', 'iws-blocks' ),
				'add_new_item'       => __( 'Add testimonial', 'iws-blocks' ),
				'edit_item'          => __( 'Edit testimonial', 'iws-blocks' ),
				'search_items'       => __( 'Search testimonials', 'iws-blocks' ),
				'not_found'          => __( 'No testimonials yet.', 'iws-blocks' ),
				'not_found_in_trash' => __( 'No testimonials in the trash.', 'iws-blocks' ),
			),
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 21,
			'supports'      => array( 'title', 'thumbnail', 'custom-fields' ),
		)
	);

	register_post_type(
		'iws_program',
		$common + array(
			'labels'        => array(
				'name'               => __( 'Programs', 'iws-blocks' ),
				'singular_name'      => __( 'Program', 'iws-blocks' ),
				'add_new_item'       => __( 'Add program', 'iws-blocks' ),
				'edit_item'          => __( 'Edit program', 'iws-blocks' ),
				'search_items'       => __( 'Search programs', 'iws-blocks' ),
				'not_found'          => __( 'No programs yet.', 'iws-blocks' ),
				'not_found_in_trash' => __( 'No programs in the trash.', 'iws-blocks' ),
			),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 22,
			'supports'      => array( 'title', 'page-attributes', 'custom-fields' ),
		)
	);

	foreach ( iws_blocks_cpt_fields() as $type => $fields ) {
		foreach ( $fields as $key => $field ) {
			$is_list = 'programs' === $field['type'];
			$is_int  = 'page' === $field['type'];
			register_post_meta(
				$type,
				$key,
				array(
					'single'            => true,
					'type'              => $is_list ? 'array' : ( $is_int ? 'integer' : 'string' ),
					'default'           => $is_list ? array() : ( $is_int ? 0 : '' ),
					'show_in_rest'      => $is_list ? array( 'schema' => array( 'items' => array( 'type' => 'integer' ) ) ) : true,
					'sanitize_callback' => function ( $value ) use ( $field ) {
						return iws_blocks_sanitize_field( $value, $field );
					},
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'iws_blocks_register_post_types' );

/**
 * Podcast episodes: public, with their own archive at /podcast/ (the menu's
 * Podcast link and the Latest content pattern already point there). Episodes
 * share Categories and Tags with articles, as on the current site. Content
 * comes over from the current site with the IWS Content Sync plugin; the old
 * /podcasts/<slug>/ addresses get redirects at launch (`wp iws-sync redirects`).
 */
function iws_blocks_register_podcast() {
	register_post_type(
		'podcast',
		array(
			'labels'        => array(
				'name'               => __( 'Podcasts', 'iws-blocks' ),
				'singular_name'      => __( 'Podcast episode', 'iws-blocks' ),
				'add_new_item'       => __( 'Add episode', 'iws-blocks' ),
				'edit_item'          => __( 'Edit episode', 'iws-blocks' ),
				'view_item'          => __( 'View episode', 'iws-blocks' ),
				'all_items'          => __( 'All episodes', 'iws-blocks' ),
				'search_items'       => __( 'Search episodes', 'iws-blocks' ),
				'not_found'          => __( 'No episodes yet.', 'iws-blocks' ),
				'not_found_in_trash' => __( 'No episodes in the trash.', 'iws-blocks' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'podcast',
			'rewrite'       => array(
				'slug'       => 'podcast',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-microphone',
			'menu_position' => 6,
			'supports'      => array( 'title', 'editor', 'excerpt', 'author', 'thumbnail', 'custom-fields', 'revisions', 'comments' ),
			'taxonomies'    => array( 'category', 'post_tag' ),
		)
	);
}
add_action( 'init', 'iws_blocks_register_podcast' );

/**
 * The episode's player address (e.g. https://player.captivate.fm/episode/…).
 * Edited in the Custom Fields panel; filled in by the content sync.
 */
function iws_blocks_register_podcast_meta() {
	register_post_meta(
		'podcast',
		'iws_podcast_player',
		array(
			'single'            => true,
			'type'              => 'string',
			'default'           => '',
			'show_in_rest'      => true,
			'sanitize_callback' => fn( $value ) => esc_url_raw( (string) $value, array( 'https' ) ),
			'auth_callback'     => fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id ),
		)
	);
}
add_action( 'init', 'iws_blocks_register_podcast_meta' );

/**
 * Show the episode's player above its text on the episode page.
 *
 * @param string   $content Rendered Post Content block.
 * @param array    $parsed  Parsed block.
 * @param WP_Block $block   Block instance.
 * @return string
 */
function iws_blocks_podcast_player( $content, $parsed, $block ) {
	$post_id = (int) ( $block->context['postId'] ?? 0 );
	if ( ! $post_id || 'podcast' !== get_post_type( $post_id ) || ! is_singular( 'podcast' ) ) {
		return $content;
	}
	$player = (string) get_post_meta( $post_id, 'iws_podcast_player', true );
	if ( '' === $player ) {
		return $content;
	}
	$figure = sprintf(
		'<figure class="iws-podcast-player"><iframe src="%1$s" title="%2$s" width="100%%" height="200" loading="lazy" allow="clipboard-write" referrerpolicy="strict-origin-when-cross-origin"></iframe><figcaption class="screen-reader-text">%3$s</figcaption></figure>',
		esc_url( $player ),
		/* translators: %s: episode title */
		esc_attr( sprintf( __( 'Listen: %s', 'iws-blocks' ), get_the_title( $post_id ) ) ),
		/* translators: %s: episode title */
		esc_html( sprintf( __( 'Audio player for the episode "%s"', 'iws-blocks' ), get_the_title( $post_id ) ) )
	);
	return $figure . $content;
}
add_filter( 'render_block_core/post-content', 'iws_blocks_podcast_player', 10, 3 );

/**
 * Refresh permalinks once after an update adds a public post type, so its
 * addresses work without a trip to Settings → Permalinks.
 */
function iws_blocks_maybe_flush_rewrites() {
	$version = 'podcast-1';
	if ( get_option( 'iws_blocks_rewrites' ) !== $version ) {
		flush_rewrite_rules( false );
		update_option( 'iws_blocks_rewrites', $version );
	}
}
add_action( 'init', 'iws_blocks_maybe_flush_rewrites', 99 );

/**
 * Sanitize one field value by its type.
 *
 * @param mixed $value Raw value.
 * @param array $field Field definition.
 * @return mixed
 */
function iws_blocks_sanitize_field( $value, $field ) {
	switch ( $field['type'] ) {
		case 'textarea':
			return sanitize_textarea_field( (string) $value );
		case 'url':
			return esc_url_raw( (string) $value, array( 'https', 'http' ) );
		case 'page':
			return absint( $value );
		case 'programs':
			return array_values( array_filter( array_map( 'absint', (array) $value ) ) );
		case 'select':
			return array_key_exists( (string) $value, $field['options'] ) ? (string) $value : '';
		default:
			return sanitize_text_field( (string) $value );
	}
}

/**
 * Short records: use the plain form, not the block editor.
 *
 * @param bool   $use_blocks Whether to use the block editor.
 * @param string $post_type  Post type.
 * @return bool
 */
function iws_blocks_classic_forms( $use_blocks, $post_type ) {
	return in_array( $post_type, array( 'iws_testimonial', 'iws_program' ), true ) ? false : $use_blocks;
}
add_filter( 'use_block_editor_for_post_type', 'iws_blocks_classic_forms', 10, 2 );

/**
 * Clearer title placeholder on the forms.
 *
 * @param string  $text Placeholder.
 * @param WP_Post $post Post.
 * @return string
 */
function iws_blocks_title_placeholder( $text, $post ) {
	if ( 'iws_testimonial' === $post->post_type ) {
		return __( 'Full name', 'iws-blocks' );
	}
	if ( 'iws_program' === $post->post_type ) {
		return __( 'Program name', 'iws-blocks' );
	}
	return $text;
}
add_filter( 'enter_title_here', 'iws_blocks_title_placeholder', 10, 2 );

/**
 * The details box on each form.
 */
function iws_blocks_add_meta_boxes() {
	foreach ( array_keys( iws_blocks_cpt_fields() ) as $type ) {
		add_meta_box( 'iws-details', __( 'Details', 'iws-blocks' ), 'iws_blocks_render_meta_box', $type, 'normal', 'high' );
		remove_meta_box( 'postcustom', $type, 'normal' );
	}
}
add_action( 'add_meta_boxes', 'iws_blocks_add_meta_boxes' );

/**
 * Programs in menu order, for pickers and blocks.
 *
 * @return WP_Post[]
 */
function iws_blocks_get_programs() {
	return get_posts(
		array(
			'post_type'      => 'iws_program',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);
}

/**
 * Render the details box.
 *
 * @param WP_Post $post Post being edited.
 */
function iws_blocks_render_meta_box( $post ) {
	wp_nonce_field( 'iws_blocks_meta', 'iws_blocks_meta_nonce' );
	echo '<table class="form-table" role="presentation">';
	foreach ( iws_blocks_cpt_fields()[ $post->post_type ] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = 'iws-f-' . $key;
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		switch ( $field['type'] ) {
			case 'textarea':
				printf( '<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( $value ) );
				break;
			case 'select':
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $field['options'] as $opt => $label ) {
					printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $opt ), selected( $value, $opt, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'page':
				wp_dropdown_pages(
					array(
						'name'              => esc_attr( $key ),
						'id'                => esc_attr( $id ),
						'selected'          => (int) $value,
						'show_option_none'  => esc_html__( '— Choose a page —', 'iws-blocks' ),
						'option_none_value' => '0',
					)
				);
				break;
			case 'programs':
				$programs = iws_blocks_get_programs();
				if ( ! $programs ) {
					echo '<p>' . esc_html__( 'Add programs under Programs first.', 'iws-blocks' ) . '</p>';
				}
				echo '<fieldset id="' . esc_attr( $id ) . '">';
				foreach ( $programs as $program ) {
					printf(
						'<label style="display:block;margin:2px 0"><input type="checkbox" name="%1$s[]" value="%2$d"%3$s> %4$s</label>',
						esc_attr( $key ),
						(int) $program->ID,
						checked( in_array( $program->ID, (array) $value, true ), true, false ),
						esc_html( get_the_title( $program ) )
					);
				}
				echo '</fieldset>';
				break;
			default:
				printf(
					'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text">',
					'url' === $field['type'] ? 'url' : 'text',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( $value )
				);
		}
		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	if ( 'iws_testimonial' === $post->post_type ) {
		echo '<tr><th scope="row">' . esc_html__( 'Photo', 'iws-blocks' ) . '</th><td><p class="description">' . esc_html__( 'Set it with "Featured image" in the sidebar. Only use names, results and photos the person has agreed to share.', 'iws-blocks' ) . '</p></td></tr>';
	}
	echo '</table>';
}

/**
 * Save the details box.
 *
 * @param int $post_id Post ID.
 */
function iws_blocks_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['iws_blocks_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['iws_blocks_meta_nonce'] ), 'iws_blocks_meta' ) ) {
		return;
	}
	if ( wp_is_post_autosave( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type = get_post_type( $post_id );
	foreach ( iws_blocks_cpt_fields()[ $type ] ?? array() as $key => $field ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field type below.
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ( 'programs' === $field['type'] ? array() : '' );
		update_post_meta( $post_id, $key, iws_blocks_sanitize_field( $raw, $field ) );
	}
}
add_action( 'save_post_iws_testimonial', 'iws_blocks_save_meta_box' );
add_action( 'save_post_iws_program', 'iws_blocks_save_meta_box' );

/**
 * List-screen columns, so editors can scan without opening each one.
 *
 * @param array $cols Columns.
 * @return array
 */
function iws_blocks_testimonial_columns( $cols ) {
	return array(
		'cb'         => $cols['cb'],
		'title'      => __( 'Name', 'iws-blocks' ),
		'iws_result' => __( 'Result', 'iws-blocks' ),
		'iws_kind'   => __( 'Type', 'iws-blocks' ),
		'date'       => $cols['date'],
	);
}
add_filter( 'manage_iws_testimonial_posts_columns', 'iws_blocks_testimonial_columns' );

/**
 * Program list columns.
 *
 * @param array $cols Columns.
 * @return array
 */
function iws_blocks_program_columns( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => __( 'Program', 'iws-blocks' ),
		'iws_goal'  => __( 'Goal', 'iws-blocks' ),
		'iws_price' => __( 'Price', 'iws-blocks' ),
		'iws_page'  => __( 'Page', 'iws-blocks' ),
	);
}
add_filter( 'manage_iws_program_posts_columns', 'iws_blocks_program_columns' );

/**
 * Column values for both lists.
 *
 * @param string $col     Column key.
 * @param int    $post_id Post ID.
 */
function iws_blocks_cpt_column( $col, $post_id ) {
	switch ( $col ) {
		case 'iws_kind':
			echo esc_html( get_post_meta( $post_id, 'iws_video', true ) ? __( 'Video', 'iws-blocks' ) : __( 'Quote', 'iws-blocks' ) );
			break;
		case 'iws_goal':
			$goal = get_post_meta( $post_id, 'iws_goal', true );
			echo esc_html( iws_blocks_cpt_fields()['iws_program']['iws_goal']['options'][ $goal ] ?? '' );
			break;
		case 'iws_page':
			$page = (int) get_post_meta( $post_id, 'iws_page', true );
			if ( $page ) {
				printf( '<a href="%1$s">%2$s</a>', esc_url( get_permalink( $page ) ), esc_html( get_the_title( $page ) ) );
			}
			break;
		case 'iws_result':
		case 'iws_price':
			echo esc_html( get_post_meta( $post_id, $col, true ) );
			break;
	}
}
add_action( 'manage_iws_testimonial_posts_custom_column', 'iws_blocks_cpt_column', 10, 2 );
add_action( 'manage_iws_program_posts_custom_column', 'iws_blocks_cpt_column', 10, 2 );
