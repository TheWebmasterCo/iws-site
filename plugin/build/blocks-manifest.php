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
	)
);
