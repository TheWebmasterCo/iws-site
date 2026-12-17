<?php
// This file is generated. Do not modify it manually.
return array(
	'case-spotlight' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/case-spotlight',
		'version' => '0.1.0',
		'title' => 'Case Study Spotlight',
		'category' => 'iws',
		'icon' => 'excerpt-view',
		'description' => 'Client stories as a list beside one large video. Choosing a client plays their story in the large player; on phones each story opens under its name. Without JavaScript every story shows in full.',
		'keywords' => array(
			'case study',
			'video',
			'testimonials',
			'stories',
			'clients'
		),
		'textdomain' => 'iws-blocks',
		'allowedBlocks' => array(
			'iws/case-story'
		),
		'attributes' => array(
			'moreText' => array(
				'type' => 'string',
				'default' => ''
			),
			'moreUrl' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'list',
				'label' => 'List beside video',
				'isDefault' => true
			),
			array(
				'name' => 'reel',
				'label' => 'Video with thumbnails below'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'case-story' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/case-story',
		'version' => '0.1.0',
		'title' => 'Case Study Story',
		'category' => 'iws',
		'icon' => 'format-video',
		'description' => 'One client story in a Case Study Spotlight: who they are, a one-line summary, their video, an optional line from it and a link to the full case study.',
		'textdomain' => 'iws-blocks',
		'parent' => array(
			'iws/case-spotlight'
		),
		'allowedBlocks' => array(
			'iws/lite-video',
			'core/paragraph'
		),
		'attributes' => array(
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'role' => array(
				'type' => 'string',
				'default' => ''
			),
			'summary' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkText' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'countdown-ticket' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/countdown-ticket',
		'version' => '0.1.0',
		'title' => 'Countdown Ticket',
		'category' => 'iws',
		'icon' => 'tickets-alt',
		'description' => 'A ticket with a deadline countdown that switches to "closed" by itself. For scholarships, enrollment windows and events.',
		'keywords' => array(
			'deadline',
			'countdown',
			'scholarship',
			'event',
			'ticket'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'eyebrow' => array(
				'type' => 'string',
				'default' => ''
			),
			'amount' => array(
				'type' => 'string',
				'default' => ''
			),
			'amountLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'facts' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'label' => array(
							'type' => 'string'
						),
						'value' => array(
							'type' => 'string'
						)
					)
				)
			),
			'deadline' => array(
				'type' => 'string',
				'default' => ''
			),
			'closedText' => array(
				'type' => 'string',
				'default' => 'Applications closed'
			),
			'linkText' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkNewTab' => array(
				'type' => 'boolean',
				'default' => false
			),
			'kind' => array(
				'type' => 'string',
				'default' => 'deadline',
				'enum' => array(
					'deadline',
					'event'
				)
			),
			'eventName' => array(
				'type' => 'string',
				'default' => ''
			),
			'eventDescription' => array(
				'type' => 'string',
				'default' => ''
			),
			'eventOnlineUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'eventPlace' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'dark',
				'label' => 'Bedrock',
				'isDefault' => true
			),
			array(
				'name' => 'light',
				'label' => 'Light with stub'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'interactivity' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'eyebrow' => '2027 cycle · Now open',
				'amount' => '$1,000',
				'amountLabel' => 'awarded to one student',
				'facts' => array(
					array(
						'label' => 'Who',
						'value' => 'US undergrad or grad students, any field'
					),
					array(
						'label' => 'Essay',
						'value' => 'Entrepreneurial path vs. corporate career'
					)
				),
				'deadline' => '2027-01-15T23:59'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'cta-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/cta-card',
		'version' => '0.1.0',
		'title' => 'CTA Card',
		'category' => 'iws',
		'icon' => 'button',
		'description' => 'A boxed call to action: label, heading, short text, optional fact chips and one button. Can stay in view while the column beside it scrolls.',
		'keywords' => array(
			'call to action',
			'quiz',
			'offer',
			'box',
			'sticky'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'sticky' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'styles' => array(
			array(
				'name' => 'dark',
				'label' => 'Bedrock',
				'isDefault' => true
			),
			array(
				'name' => 'light',
				'label' => 'White'
			),
			array(
				'name' => 'champagne',
				'label' => 'Champagne'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'padding' => true,
				'margin' => true
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'className' => 'is-style-eyebrow',
						'content' => 'The 2-minute quiz'
					)
				),
				array(
					'name' => 'core/heading',
					'attributes' => array(
						'level' => 3,
						'content' => 'So what\'s standing between you and greater wealth?'
					)
				),
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Answer 12 questions and discover your financial trap, so you know where to focus first.'
					)
				),
				array(
					'name' => 'core/buttons',
					'innerBlocks' => array(
						array(
							'name' => 'core/button',
							'attributes' => array(
								'text' => 'Start the quiz',
								'url' => '/quiz/'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'events-strip' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/events-strip',
		'version' => '0.1.0',
		'title' => 'Calendar Strip',
		'category' => 'iws',
		'icon' => 'calendar-alt',
		'description' => 'For the top bar: a "This week" button that opens the week\'s live sessions, and the next live event beside it. Reads the same hourly calendar feed as Upcoming Events.',
		'keywords' => array(
			'events',
			'calendar',
			'this week',
			'next live',
			'header',
			'top bar'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'buttonText' => array(
				'type' => 'string',
				'default' => 'This week'
			),
			'heading' => array(
				'type' => 'string',
				'default' => 'This week, live'
			),
			'nextLabel' => array(
				'type' => 'string',
				'default' => 'Next live'
			),
			'liveLabel' => array(
				'type' => 'string',
				'default' => 'Live now'
			),
			'count' => array(
				'type' => 'number',
				'default' => 6
			),
			'showMembers' => array(
				'type' => 'boolean',
				'default' => true
			),
			'moreText' => array(
				'type' => 'string',
				'default' => 'See upcoming dates'
			),
			'moreUrl' => array(
				'type' => 'string',
				'default' => '/events/'
			)
		),
		'supports' => array(
			'html' => false,
			'interactivity' => true,
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'feature-split' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/feature-split',
		'version' => '0.1.0',
		'title' => 'Feature Split',
		'category' => 'iws',
		'icon' => 'align-pull-left',
		'description' => 'A spotlight for one program: copy, bullets and a button on one side, a price or "stamp" panel on the other.',
		'keywords' => array(
			'program',
			'spotlight',
			'offer',
			'price',
			'feature',
			'course'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'stampTop' => array(
				'type' => 'string',
				'default' => ''
			),
			'stampValue' => array(
				'type' => 'string',
				'default' => ''
			),
			'stampBottom' => array(
				'type' => 'string',
				'default' => ''
			),
			'nextProgram' => array(
				'type' => 'string',
				'default' => ''
			),
			'stampSide' => array(
				'type' => 'string',
				'default' => 'right',
				'enum' => array(
					'left',
					'right'
				)
			),
			'schemaType' => array(
				'type' => 'string',
				'default' => 'none',
				'enum' => array(
					'none',
					'Course'
				)
			),
			'schemaName' => array(
				'type' => 'string',
				'default' => ''
			),
			'schemaDescription' => array(
				'type' => 'string',
				'default' => ''
			),
			'schemaPrice' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'styles' => array(
			array(
				'name' => 'dark',
				'label' => 'Bedrock',
				'isDefault' => true
			),
			array(
				'name' => 'champagne',
				'label' => 'Champagne'
			),
			array(
				'name' => 'ticket',
				'label' => 'Ticket (white, cream stub)'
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
				'stampTop' => 'Learn it live',
				'stampValue' => '$0',
				'stampBottom' => 'The foundation'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'className' => 'is-style-eyebrow',
						'content' => 'Free · Start here'
					)
				),
				array(
					'name' => 'core/heading',
					'attributes' => array(
						'level' => 3,
						'content' => 'The Millionaire Intensive'
					)
				),
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'The full framework for living the Corporate Life, and the foundation for everything else.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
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
	'link-group-card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/link-group-card',
		'version' => '0.1.0',
		'title' => 'Link Group Card',
		'category' => 'iws',
		'icon' => 'list-view',
		'description' => 'A goal or category with its links, each with a one-line description, such as programs grouped by goal.',
		'keywords' => array(
			'links',
			'programs',
			'menu',
			'group',
			'list'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'heading' => array(
				'type' => 'string',
				'default' => ''
			),
			'headingLevel' => array(
				'type' => 'number',
				'default' => 3
			),
			'goal' => array(
				'type' => 'string',
				'default' => '',
				'enum' => array(
					'',
					'make',
					'keep',
					'invest',
					'team'
				)
			),
			'links' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'label' => array(
							'type' => 'string'
						),
						'description' => array(
							'type' => 'string'
						),
						'url' => array(
							'type' => 'string'
						),
						'opensInNewTab' => array(
							'type' => 'boolean'
						)
					)
				)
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
				'background' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'heading' => 'Make more money',
				'links' => array(
					array(
						'label' => 'Fast Cash Coaching',
						'description' => 'Mentoring program',
						'url' => '#'
					),
					array(
						'label' => 'Money Acceleration Coaching',
						'description' => '3, 6 and 12-month coaching',
						'url' => '#'
					)
				)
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
	'mega-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/mega-item',
		'version' => '0.1.0',
		'title' => 'Mega Nav Item',
		'category' => 'iws',
		'icon' => 'menu-alt',
		'description' => 'One top-level menu item. Add blocks inside it to give it a panel; leave it empty for a plain link.',
		'textdomain' => 'iws-blocks',
		'parent' => array(
			'iws/mega-nav'
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'panel' => array(
				'type' => 'string',
				'default' => 'full',
				'enum' => array(
					'full',
					'compact'
				)
			),
			'tone' => array(
				'type' => 'string',
				'default' => 'light',
				'enum' => array(
					'light',
					'dark'
				)
			),
			'highlight' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'html' => false,
			'interactivity' => true,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'mega-nav' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/mega-nav',
		'version' => '0.1.0',
		'title' => 'Mega Nav',
		'category' => 'iws',
		'icon' => 'menu',
		'description' => 'The main menu: top items that open wide panels (light or dark) or small dropdowns on desktop, and a full-page menu on phones and tablets.',
		'keywords' => array(
			'menu',
			'navigation',
			'mega menu',
			'header'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'ariaLabel' => array(
				'type' => 'string',
				'default' => 'Main'
			)
		),
		'allowedBlocks' => array(
			'iws/mega-item',
			'iws/mega-nav-extras'
		),
		'supports' => array(
			'html' => false,
			'interactivity' => true,
			'inserter' => true,
			'multiple' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'mega-nav-extras' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/mega-nav-extras',
		'version' => '0.1.0',
		'title' => 'Mobile Menu Extras',
		'category' => 'iws',
		'icon' => 'smartphone',
		'description' => 'Blocks shown only in the full-page menu on phones and tablets, below the menu items: the quiz button, member links, the phone number.',
		'textdomain' => 'iws-blocks',
		'parent' => array(
			'iws/mega-nav'
		),
		'supports' => array(
			'html' => false,
			'multiple' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'menu-link' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/menu-link',
		'version' => '0.1.0',
		'title' => 'Menu Link',
		'category' => 'iws',
		'icon' => 'admin-links',
		'description' => 'A link with an optional one-line description, for menu panels. The Tile style shows the label as a small heading.',
		'keywords' => array(
			'link',
			'menu',
			'navigation'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'opensInNewTab' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Link',
				'isDefault' => true
			),
			array(
				'name' => 'tile',
				'label' => 'Tile'
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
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
					'Tax strategists',
					'Entity specialists',
					'Trust attorneys',
					'Investment experts'
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'pillar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/pillar',
		'version' => '0.1.0',
		'title' => 'Pillar',
		'category' => 'iws',
		'icon' => 'flag',
		'description' => 'One pillar in a Pillar Sequence: emblem, name, title, one-line summary and the full text.',
		'keywords' => array(
			'pillar',
			'step'
		),
		'textdomain' => 'iws-blocks',
		'parent' => array(
			'iws/pillars'
		),
		'usesContext' => array(
			'iws/pillarSteps',
			'iws/pillarIndex',
			'iws/pillarShowSteps'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'make',
					'keep',
					'invest',
					'team'
				),
				'default' => 'make'
			),
			'short' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'summary' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'pillars' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/pillars',
		'version' => '0.1.0',
		'title' => 'Pillar Sequence',
		'category' => 'iws',
		'icon' => 'editor-ol',
		'description' => 'Ordered pillars, each in its own full-width band with an emblem. Optional: a step strip in each band, and alternating the emblem side.',
		'keywords' => array(
			'pillars',
			'steps',
			'sequence',
			'make',
			'keep',
			'invest',
			'team'
		),
		'textdomain' => 'iws-blocks',
		'allowedBlocks' => array(
			'iws/pillar'
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'full'
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'iws/pillar',
					'attributes' => array(
						'icon' => 'make',
						'short' => 'Make',
						'label' => 'Make Money',
						'title' => 'Make it.',
						'summary' => 'Build income and wealth at the same time.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'attributes' => array(
			'steps' => array(
				'type' => 'boolean',
				'default' => false
			),
			'alternate' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'providesContext' => array(
			'iws/pillarShowSteps' => 'steps'
		)
	),
	'program-mark' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/program-mark',
		'version' => '0.1.0',
		'title' => 'Program Mark',
		'category' => 'iws',
		'icon' => 'awards',
		'description' => 'A program\'s mark: its icon tile, the full lockup with the stacked name, or a small chip for lists and calendars. Names and icons come from one shared program list.',
		'keywords' => array(
			'program',
			'logo',
			'mark',
			'icon',
			'badge',
			'millionaire intensive',
			'big table'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'program' => array(
				'type' => 'string',
				'default' => 'tmi'
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'lockup',
				'enum' => array(
					'tile',
					'lockup',
					'chip'
				)
			),
			'size' => array(
				'type' => 'number',
				'default' => 72
			),
			'linkToProgram' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'styles' => array(
			array(
				'name' => 'light',
				'label' => 'On light',
				'isDefault' => true
			),
			array(
				'name' => 'dark',
				'label' => 'On dark'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'program' => 'tmi',
				'layout' => 'lockup'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'program-path' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/program-path',
		'version' => '0.1.0',
		'title' => 'Program Path',
		'category' => 'iws',
		'icon' => 'networking',
		'description' => 'Several programs as cards on the left, with gold lines that meet at one destination card on the right (such as The Big Table). No order implied: every card is its own link.',
		'keywords' => array(
			'programs',
			'path',
			'big table',
			'destination',
			'cards'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'items' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'mark' => array(
							'type' => 'string'
						),
						'label' => array(
							'type' => 'string'
						),
						'title' => array(
							'type' => 'string'
						),
						'description' => array(
							'type' => 'string'
						),
						'url' => array(
							'type' => 'string'
						)
					)
				)
			),
			'linkText' => array(
				'type' => 'string',
				'default' => 'Learn more'
			),
			'destMark' => array(
				'type' => 'string',
				'default' => 'big-table'
			),
			'destLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'destTitle' => array(
				'type' => 'string',
				'default' => ''
			),
			'destDescription' => array(
				'type' => 'string',
				'default' => ''
			),
			'destUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'destLinkText' => array(
				'type' => 'string',
				'default' => ''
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
				'items' => array(
					array(
						'mark' => 'tmi',
						'label' => 'Learn it live',
						'title' => 'The Millionaire Intensive',
						'description' => 'Free. The full Corporate Life framework',
						'url' => '#'
					),
					array(
						'mark' => 'fast-cash',
						'label' => 'Income Acceleration',
						'title' => 'Fast Cash Coaching',
						'description' => 'Mentoring program',
						'url' => '#'
					)
				),
				'destTitle' => 'The Big Table',
				'destDescription' => 'A global community of business owners',
				'destUrl' => '#',
				'destLinkText' => 'Apply or book a call'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'reach-stats' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/reach-stats',
		'version' => '0.1.0',
		'title' => 'Reach Stats',
		'category' => 'iws',
		'icon' => 'groups',
		'description' => 'Audience figures (subscribers, followers, Big Table members) from Settings → IWS Reach, counting up as they scroll into view.',
		'keywords' => array(
			'followers',
			'subscribers',
			'stats',
			'social',
			'numbers'
		),
		'textdomain' => 'iws-blocks',
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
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
			),
			array(
				'name' => 'tile',
				'label' => 'Tile (stats row)'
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
	'reviews-feed' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/reviews-feed',
		'version' => '0.1.0',
		'title' => 'Reviews Feed',
		'category' => 'iws',
		'icon' => 'star-filled',
		'description' => 'Shows a reviews plugin\'s feed (Business Reviews Bundle collection) in IWS styling. Until the plugin and collection are set up, the cards placed inside show instead.',
		'keywords' => array(
			'reviews',
			'testimonials',
			'google'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'shortcode' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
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
		'description' => 'A proof number with a short label, such as 6× NYT bestselling author.',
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
				'value' => '6×',
				'label' => 'NYT bestselling author'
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
	),
	'team-diagram' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/team-diagram',
		'version' => '0.1.0',
		'title' => 'Team Diagram',
		'category' => 'iws',
		'icon' => 'networking',
		'description' => 'The integrated-team picture: specialists arranged around one shared plan. Labels are real text, readable by search engines and screen readers.',
		'keywords' => array(
			'team',
			'diagram',
			'specialists',
			'hub',
			'network'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'hubTitle' => array(
				'type' => 'string',
				'default' => ''
			),
			'hubText' => array(
				'type' => 'string',
				'default' => ''
			),
			'caption' => array(
				'type' => 'string',
				'default' => ''
			),
			'nodes' => array(
				'type' => 'array',
				'default' => array(
					array(
						'title' => 'Tax strategists',
						'sub' => 'Keep more'
					),
					array(
						'title' => 'Entity specialists',
						'sub' => 'Structure'
					),
					array(
						'title' => 'Investment experts',
						'sub' => 'Grow'
					),
					array(
						'title' => 'Trust attorneys',
						'sub' => 'Protect'
					)
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'title' => array(
							'type' => 'string'
						),
						'sub' => array(
							'type' => 'string'
						)
					)
				)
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
			),
			array(
				'name' => 'spotlight',
				'label' => 'Spotlight (large, dark hub)'
			)
		),
		'supports' => array(
			'html' => false,
			'anchor' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'hubTitle' => 'One plan',
				'hubText' => 'built before the year starts'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'testimonial-slider' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/testimonial-slider',
		'version' => '0.1.0',
		'title' => 'Testimonial Slider',
		'category' => 'iws',
		'icon' => 'format-quote',
		'description' => 'Member stories with their results, swipeable with arrows. Text and video stories come from Testimonials in the admin menu.',
		'keywords' => array(
			'testimonial',
			'review',
			'story',
			'quote',
			'carousel',
			'slider'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'all',
					'program',
					'picked'
				),
				'default' => 'all'
			),
			'program' => array(
				'type' => 'number',
				'default' => 0
			),
			'ids' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'number'
				),
				'default' => array(
					
				)
			),
			'max' => array(
				'type' => 'number',
				'default' => 6
			),
			'label' => array(
				'type' => 'string',
				'default' => 'Member stories'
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
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js',
		'render' => 'file:./render.php'
	),
	'upcoming-events' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'iws/upcoming-events',
		'version' => '0.1.0',
		'title' => 'Upcoming Events',
		'category' => 'iws',
		'icon' => 'calendar-alt',
		'description' => 'The next events from the calendar, each with its program\'s mark, date, time and link. Or one line: the next date for a program. Refreshed hourly; members-only events stay out.',
		'keywords' => array(
			'events',
			'calendar',
			'upcoming',
			'schedule',
			'next',
			'live'
		),
		'textdomain' => 'iws-blocks',
		'attributes' => array(
			'layout' => array(
				'type' => 'string',
				'default' => 'cards',
				'enum' => array(
					'cards',
					'line'
				)
			),
			'count' => array(
				'type' => 'number',
				'default' => 4
			),
			'program' => array(
				'type' => 'string',
				'default' => ''
			),
			'showMembers' => array(
				'type' => 'boolean',
				'default' => false
			),
			'lineLabel' => array(
				'type' => 'string',
				'default' => 'Next live'
			),
			'moreText' => array(
				'type' => 'string',
				'default' => 'See the full calendar'
			),
			'moreUrl' => array(
				'type' => 'string',
				'default' => '/events/'
			)
		),
		'styles' => array(
			array(
				'name' => 'light',
				'label' => 'On light',
				'isDefault' => true
			),
			array(
				'name' => 'dark',
				'label' => 'On dark'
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
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
