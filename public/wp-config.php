<?php
if (! file_exists($composer = dirname(__DIR__).'/vendor/autoload.php')) {
	exit('Run `composer install`');
}

require $composer;

require_once dirname(__DIR__).'/config.php';

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
