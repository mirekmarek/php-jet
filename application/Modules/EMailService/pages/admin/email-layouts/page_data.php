<?php
return [
	'id' => 'email-layouts',
	'name' => 'EMail layouts',
	'is_active' => true,
	'SSL_required' => false,
	'title' => 'e-mail layouts',
	'icon' => 'square-envelope',
	'menu_title' => 'e-mail layouts',
	'breadcrumb_title' => 'e-mail layouts',
	'order' => 0,
	'is_secret' => false,
	'layout_script_name' => 'default',
	'http_headers' => [
	],
	'parameters' => [
	],
	'meta_tags' => [
	],
	'contents' => [
		[
			'module_name' => 'EMailService',
			'controller_name' => 'AdminLayouts',
			'controller_action' => 'listing',
			'parameters' => [
			],
			'is_cacheable' => false,
			'output_position' => '__main__',
			'output_position_order' => 1,
		],
	],
];
