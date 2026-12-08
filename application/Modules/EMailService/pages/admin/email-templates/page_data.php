<?php
return [
	'id' => 'email-templates',
	'name' => 'EMail templates',
	'is_active' => true,
	'SSL_required' => false,
	'title' => 'e-mail templates',
	'icon' => 'envelopes-bulk',
	'menu_title' => 'e-mail templates',
	'breadcrumb_title' => 'e-mail templates',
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
			'controller_name' => 'AdminTemplates',
			'controller_action' => 'listing',
			'parameters' => [
			],
			'is_cacheable' => false,
			'output_position' => '__main__',
			'output_position_order' => 1,
		],
	],
];
