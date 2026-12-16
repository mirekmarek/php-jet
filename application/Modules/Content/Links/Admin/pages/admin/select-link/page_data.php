<?php
return [
	'id' => 'dialog-select-link',
	'name' => 'Dialog - Select link',
	'is_active' => true,
	'SSL_required' => false,
	'title' => 'Select link',
	'icon' => 'link',
	'menu_title' => 'Select link',
	'breadcrumb_title' => 'Select link',
	'order' => 0,
	'is_secret' => false,
	'layout_script_name' => 'dialog',
	'http_headers' => [
	],
	'parameters' => [
	],
	'meta_tags' => [
	],
	'contents' => [
		[
			'module_name' => 'Content.Links.Admin',
			'controller_name' => 'DialogSelectLink',
			'controller_action' => 'default',
			'parameters' => [
			],
			'is_cacheable' => false,
			'output_position' => '__main__',
			'output_position_order' => 1,
		],
	],
];
