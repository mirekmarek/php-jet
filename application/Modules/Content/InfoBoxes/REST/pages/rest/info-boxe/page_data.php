<?php
return [
	'id' => 'info-boxes',
	'name' => 'InfoBoxes',
	'is_active' => true,
	'SSL_required' => false,
	'title' => 'Info Boxes',
	'icon' => '',
	'menu_title' => 'Info Boxes',
	'breadcrumb_title' => 'Info Boxes',
	'order' => 0,
	'is_secret' => false,
	'layout_script_name' => '',
	'http_headers' => [
	],
	'parameters' => [
	],
	'meta_tags' => [
	],
	'contents' => [
		[
			'module_name' => '',
			'controller_name' => 'Main',
			'controller_action' => 'get_info_box',
			'parameters' => [
			],
			'is_cacheable' => false,
			'output_position' => '',
			'output_position_order' => 0,
		],
	],
];
