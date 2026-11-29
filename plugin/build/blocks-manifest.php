<?php
// This file is generated. Do not modify it manually.
return array(
	'hero' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/hero',
		'version' => '0.1.0',
		'title' => 'Hero',
		'category' => 'iws',
		'icon' => 'cover-image',
		'description' => 'Page-opening section: headline, copy and buttons beside a cut-out portrait with an optional nameplate.',
		'keywords' => array(
			'banner',
			'header',
			'portrait',
			'headline'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			),
			'mediaId' => array(
				'type' => 'number'
			),
			'mediaUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'mediaAlt' => array(
				'type' => 'string',
				'default' => ''
			),
			'textureId' => array(
				'type' => 'number'
			),
			'textureUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'showNameplate' => array(
				'type' => 'boolean',
				'default' => true
			),
			'nameplateName' => array(
				'type' => 'string',
				'default' => ''
			),
			'nameplateRole' => array(
				'type' => 'string',
				'default' => ''
			),
			'nameplateStat' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'full',
				'wide'
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'lite-video' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/lite-video',
		'version' => '0.1.0',
		'title' => 'Lite Video',
		'category' => 'iws',
		'icon' => 'video-alt3',
		'description' => 'YouTube or Vimeo video that shows a poster first and loads the player only when clicked, so pages stay fast.',
		'keywords' => array(
			'youtube',
			'vimeo',
			'embed',
			'video',
			'poster'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'uploadDate' => array(
				'type' => 'string',
				'default' => ''
			),
			'duration' => array(
				'type' => 'string',
				'default' => ''
			),
			'kicker' => array(
				'type' => 'string',
				'default' => ''
			),
			'chip' => array(
				'type' => 'string',
				'default' => ''
			),
			'posterId' => array(
				'type' => 'number'
			),
			'posterUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'framed' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'title' => 'Inside The Big Table',
				'kicker' => 'Watch',
				'chip' => 'Members share their deals',
				'framed' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'logo-strip' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/logo-strip',
		'version' => '0.1.0',
		'title' => 'Logo Strip',
		'category' => 'iws',
		'icon' => 'images-alt2',
		'description' => 'An "As seen on" row of press or partner logos, shown in one tone so they sit quietly.',
		'keywords' => array(
			'press',
			'as seen on',
			'logos',
			'media',
			'partners'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => 'As seen on'
			),
			'logos' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'id' => array(
							'type' => 'number'
						),
						'url' => array(
							'type' => 'string'
						),
						'alt' => array(
							'type' => 'string'
						)
					)
				)
			),
			'monochrome' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'on-light',
				'label' => 'On light',
				'isDefault' => true
			),
			array(
				'name' => 'on-dark',
				'label' => 'On dark'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'label' => 'As seen on'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'numbered-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/numbered-card',
		'version' => '0.1.0',
		'title' => 'Numbered Card',
		'category' => 'iws',
		'icon' => 'editor-ol',
		'description' => 'A numbered step or pillar with a label, title and short text. Place several in a grid.',
		'keywords' => array(
			'step',
			'pillar',
			'number',
			'card',
			'feature'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'number' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'card',
				'label' => 'Card',
				'isDefault' => true
			),
			array(
				'name' => 'plain',
				'label' => 'Plain'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'number' => '01',
				'label' => 'Make money'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/heading',
					'attributes' => array(
						'level' => 3,
						'content' => 'Build income and wealth at once'
					)
				),
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Grow income streams that don\'t depend on your hours.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'pill-rail' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/pill-rail',
		'version' => '0.1.0',
		'title' => 'Pill Rail',
		'category' => 'iws',
		'icon' => 'tag',
		'description' => 'A row of short tags, such as the asset classes members invest in.',
		'keywords' => array(
			'tags',
			'chips',
			'pills',
			'list',
			'asset classes'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'string'
				)
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'on-light',
				'label' => 'On light',
				'isDefault' => true
			),
			array(
				'name' => 'on-dark',
				'label' => 'On dark'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true
			),
			'typography' => array(
				'textAlign' => true
			),
			'layout' => false
		),
		'example' => array(
			'attributes' => array(
				'items' => array(
					'Real estate',
					'Oil & gas',
					'Storage units',
					'Cannabis',
					'Cryptocurrency'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'review-badge' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/review-badge',
		'version' => '0.1.0',
		'title' => 'Review Badge',
		'category' => 'iws',
		'icon' => 'star-filled',
		'description' => 'Google star rating and review count, refreshed daily from Google. Links to the reviews.',
		'keywords' => array(
			'google',
			'reviews',
			'rating',
			'stars',
			'proof'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'fallbackRating' => array(
				'type' => 'number',
				'default' => 4.9
			),
			'fallbackCount' => array(
				'type' => 'number',
				'default' => 110
			),
			'fallbackUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkToReviews' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'inline',
				'label' => 'Inline',
				'isDefault' => true
			),
			array(
				'name' => 'chip',
				'label' => 'Chip'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'fallbackRating' => 4.9,
				'fallbackCount' => 110
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'stat' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/stat',
		'version' => '0.1.0',
		'title' => 'Stat',
		'category' => 'iws',
		'icon' => 'chart-bar',
		'description' => 'A proof number with a short label, such as 10,000+ millionaires created.',
		'keywords' => array(
			'number',
			'proof',
			'metric',
			'fact'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'value' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'tile',
				'label' => 'Tile',
				'isDefault' => true
			),
			array(
				'name' => 'underline',
				'label' => 'Underline'
			),
			array(
				'name' => 'chip',
				'label' => 'Chip (on dark)'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'background' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'value' => '10,000+',
				'label' => 'millionaires created'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'tagged-callout' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/tagged-callout',
		'version' => '0.1.0',
		'title' => 'Tagged Callout',
		'category' => 'iws',
		'icon' => 'megaphone',
		'description' => 'A short highlighted statement with a label tag, such as "Corporate Life".',
		'keywords' => array(
			'callout',
			'highlight',
			'note',
			'tag',
			'aside'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'tag' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'gold',
				'label' => 'Gold rule',
				'isDefault' => true
			),
			array(
				'name' => 'dark',
				'label' => 'Dark'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'tag' => 'Corporate Life'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => '<strong>You can\'t optimize a paycheck.</strong> A legal operating company gives you a structure to run income through and write expenses against.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
