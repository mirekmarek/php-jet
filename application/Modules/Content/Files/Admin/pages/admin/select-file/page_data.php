<?php
return [
	'id' => 'dialog-select-file',
	'name' => 'Dialog - Select file',
	'is_active' => true,
	'SSL_required' => false,
	'title' => 'Select file',
	'icon' => 'folder-open',
	'menu_title' => 'Select file',
	'breadcrumb_title' => 'Select file',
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
			'module_name' => 'Content.Files.Admin',
			'controller_name' => 'DialogSelectFile',
			'controller_action' => 'default',
			'parameters' => [
			],
			'is_cacheable' => false,
			'output_position' => '__main__',
			'output_position_order' => 1,
		],
	],
];
