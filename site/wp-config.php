<?php
// Local copy only. Do not upload to the live server.
define( 'DB_NAME', 'arkanmisr' );
define( 'DB_USER', 'wp' );
define( 'DB_PASSWORD', 'wp' );
define( 'DB_HOST', 'db' );
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );

define( 'WP_HOME', 'http://localhost:8080' );
define( 'WP_SITEURL', 'http://localhost:8080' );

// Keep the local copy from contacting outside services or running scheduled jobs.
define( 'WP_HTTP_BLOCK_EXTERNAL', true );
define( 'DISABLE_WP_CRON', true );
define( 'AUTOMATIC_UPDATER_DISABLED', true );

define( 'WP_DEBUG', false );
@ini_set( 'display_errors', '0' );
define( 'AUTH_KEY', '9a0e971fe3a46a14ded64d86c3f193b71ffc4f59425c5cd3d938f87514edfa21' );
define( 'SECURE_AUTH_KEY', '696e3ccb316cc7e1e5ba63b23ab502123210974ed4567ce55525816de01ca14f' );
define( 'LOGGED_IN_KEY', '93d9fd28865534304b0b0ac383d25a91f8a289be725d1180c015da9771eba7c8' );
define( 'NONCE_KEY', '48b9e163fe1ab995e8782ec52b1947d3d0f05d2e8882ab313b73c5e039ce1371' );
define( 'AUTH_SALT', '49cc92aafc070753085c99fbe8c247a444a0bf2e0ffa8d77e78e373e2e78c724' );
define( 'SECURE_AUTH_SALT', '1b0ab7fdb62dd77d99174c62c3ad5ca45302b666f125528c8b8a2429676ff32a' );
define( 'LOGGED_IN_SALT', '49791e286f8f10e770c3c245af47f3b9da40a80caf031b06096f88cd2b34aebb' );
define( 'NONCE_SALT', 'b1657e620b1c376ce326e36ca2fcbfb664b37e6b6afa4bd7f43399a2705f7301' );

$table_prefix = 'da8a_';
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';
