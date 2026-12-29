<?php

use Dotenv\Dotenv;
use Dotenv\Repository\Adapter\EnvConstAdapter;
use Dotenv\Repository\Adapter\PutenvAdapter;
use Dotenv\Repository\RepositoryBuilder;

use function Env\env;

$repository = RepositoryBuilder::createWithNoAdapters()
    ->addAdapter(EnvConstAdapter::class)
    ->addWriter(PutenvAdapter::class)
    ->immutable()
    ->make();

$dotenv = Dotenv::create($repository, __DIR__, ['.env'], false);
$dotenv->load();

$dotenv->required([
    'WP_HOME',
    'WP_SITEURL'
]);

define('DB_NAME', env('DB_DATABASE'));
define('DB_USER', env('DB_USERNAME'));
define('DB_PASSWORD', env('DB_PASSWORD'));

if ($databaseUrl = env('DB_URL')) {
    define('DB_HOST', $databaseUrl);
} else {
    define('DB_HOST', env('DB_HOST').':'.env('DB_PORT'));
}

define('DB_CHARSET', env('DB_CHARSET') ?: 'utf8mb4');
define('DB_COLLATE', '');

/**
 * @link https://roots.io/salts.html
 */
define('AUTH_KEY', env('AUTH_KEY'));
define('SECURE_AUTH_KEY', env('SECURE_AUTH_KEY'));
define('LOGGED_IN_KEY', env('LOGGED_IN_KEY'));
define('NONCE_KEY', env('NONCE_KEY'));
define('AUTH_SALT', env('AUTH_SALT'));
define('SECURE_AUTH_SALT', env('SECURE_AUTH_SALT'));
define('LOGGED_IN_SALT', env('LOGGED_IN_SALT'));
define('NONCE_SALT', env('NONCE_SALT'));

$table_prefix = env('WP_TABLE_PREFIX') ?: 'wp_';

define('WP_DEBUG', env('WP_DEBUG'));
define('WP_DEFAULT_THEME', env('THEME_NAME'));

/**
 * Document Root
 *
 * @var string
 */
$publicDir = __DIR__ . '/public';

define('DISABLE_WP_CRON', true);
define('WP_HOME', env('WP_HOME'));
define('WP_SITEURL', env('WP_SITEURL'));

define('CONTENT_DIR', '/content');
define('WP_CONTENT_DIR', $publicDir . CONTENT_DIR);
define('WP_CONTENT_URL', WP_HOME . CONTENT_DIR);

define('WP_ENVIRONMENT_TYPE', env('APP_ENV'));