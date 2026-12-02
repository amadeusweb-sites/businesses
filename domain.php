<?php
domain::add('businesses', __DIR__, domain::OnlyThis, new domain([
		'folder' => 'businesses/',
		'heading' => 'AW Businesses',
		'local' => 'http://localhost/businesses/%site%/',
		'live' => 'https://%site%.amadeusweb.in/',
		'local-base' => 'http://localhost/businesses/',
		'live-base' => 'https://businesses.amadeusweb.in/',
	],
	['%folder%www', '%folder%aztras/www', '%folder%atoo'],
	false,
));
