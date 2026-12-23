<?php

return [
	[
		'output_position_order' => 1,
		'output_generator_callback'                => [
			JetApplication\PageStaticContent::class,
			'get'
		],
		'parameters'            => [
			'text_id' => 'lorem'
		]
	]
];