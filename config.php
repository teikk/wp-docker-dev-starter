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

$dotenv = Dotenv::create($repository, __DIR__, ['.env', '.env.local'], false);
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
define('AUTH_KEY',         'IKhQl#SHNuP(^ykS#5M(G${w924Zhy1fE*.$&]xzK*:SJ3p,lJ`{P+#Ko!Ith+;^');
define('SECURE_AUTH_KEY',  'dv)($?[ieaioGN!^5e+2|{OQ,d@mo4oyONmC&{J$WADBJFgpb#2DHpFuC{hiC6c ');
define('LOGGED_IN_KEY',    'BE_x/C06zc)])aF`,a;EFp94s)Jb(@+#3=3`@=;{G`Zk)tNGXq_,]YG8t:<FOH5N');
define('NONCE_KEY',        '2,OG[jfw+DWjI/6=-W>[>^fXm^B?Z!G%ml_@s&HL2rr)HOj6 bU8FT>BJnmM,hF<');
define('AUTH_SALT',        '<<sW, *wPd369!*UPGPT8lCSWc4]iMI4c4bagw,4iT4Jf NuJ5a8i^6^e+u#c^cv');
define('SECURE_AUTH_SALT', '*ayoIlx&Ex_7n!?oX8DYutg.X1Q_xDv]#%T3~U%:@=rS&ny+HwPxYnnyk=I(xo0Y');
define('LOGGED_IN_SALT',   '/T__F<32M./y8D;;fyz8_`.*>j^sy2%en5;V2/[hHgaC$nELbTR8r9pY_N~=YR)]');
define('NONCE_SALT',       'LY=k%_t:#20-&x:LiQ{cVEALeq-5Y@~z(,dqT{+1%Vd-r9KK=Uw|=JNXZms$V~&&');

$table_prefix = 'sdak_';

define('WP_DEBUG', false);
define('WP_DEFAULT_THEME', 'sage-dev-starter');

/**
 * Document Root
 *
 * @var string
 */
$publicDir = __DIR__ . '/public';

define('WP_HOME', env('WP_HOME'));
define('WP_SITEURL', env('WP_SITEURL'));


define('CONTENT_DIR', '/content');
define('WP_CONTENT_DIR', $publicDir . CONTENT_DIR);
define('WP_CONTENT_URL', WP_HOME . CONTENT_DIR);

define('WP_ENVIRONMENT_TYPE', getenv('APP_ENV'));