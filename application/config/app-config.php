<?php

defined('BASEPATH') or exit('No direct script access allowed');
/*
* --------------------------------------------------------------------------
* Base Site URL
* --------------------------------------------------------------------------
*
* URL to your CodeIgniter root. Typically this will be your base URL,
* WITH a trailing slash:
*
*   http://example.com/
*
* If this is not set then CodeIgniter will try guess the protocol, domain
* and path to your installation. However, you should always configure this
* explicitly and never rely on auto-guessing, especially in production
* environments.
*
*/
define('APP_BASE_URL', getenv('APP_BASE_URL') ?: 'http://127.0.0.1:8080/');

/*
* --------------------------------------------------------------------------
* Truefox AI brand and CRM metadata
* --------------------------------------------------------------------------
*/
define('APP_META_BRAND', 'Truefox AI Inc.');
define('APP_META_TITLE', 'Truefox AI Inc. | Enterprise AI Engineering Company');
define('APP_META_DESCRIPTION', 'Truefox AI engineers real-world AI products spanning computer vision, generative AI, agentic automation, biometrics, IoT, edge AI and custom software.');
define('APP_META_KEYWORDS', 'Truefox AI, AI engineering company, enterprise AI, computer vision, generative AI, agentic automation, biometric intelligence, IoT, edge AI, private AI assistants, custom AI development, machine learning, MLOps, custom software');

/*
* --------------------------------------------------------------------------
* Encryption Key
* IMPORTANT: Do not change this ever!
* --------------------------------------------------------------------------
*
* If you use the Encryption class, you must set an encryption key.
* See the user guide for more info.
*
* http://codeigniter.com/user_guide/libraries/encryption.html
*
* Auto added on install
*/
$crmInstallKeyFile = __DIR__ . '/crm-install-key.php';
define('APP_ENC_KEY', is_file($crmInstallKeyFile) ? require $crmInstallKeyFile : '2e885da88eab02caca7638449a2db224');
unset($crmInstallKeyFile);

/**
 * Database Credentials
 * The hostname of your database server
 */
define('APP_DB_HOSTNAME', getenv('APP_DB_HOSTNAME') ?: 'localhost');

/**
 * The username used to connect to the database
 */
define('APP_DB_USERNAME', getenv('APP_DB_USERNAME') ?: 'root');

/**
 * The password used to connect to the database
 */
define('APP_DB_PASSWORD', getenv('APP_DB_PASSWORD') !== false ? getenv('APP_DB_PASSWORD') : '');

/**
 * The name of the database you want to connect to
 */
define('APP_DB_NAME', getenv('APP_DB_NAME') ?: 'crm1corusinfo_corus');

/**
 * @since  2.3.0
 * Database charset
 */
define('APP_DB_CHARSET', 'utf8mb4');

/**
 * @since  2.3.0
 * Database collation
 */
define('APP_DB_COLLATION', 'utf8mb4_unicode_ci');

/**
 *
 * Session handler driver
 * By default the database driver will be used.
 *
 * For files session use this config:
 * define('SESS_DRIVER', 'files');
 * define('SESS_SAVE_PATH', NULL);
 * In case you are having problem with the SESS_SAVE_PATH consult with your hosting provider to set "session.save_path" value to php.ini
 *
 */
define('SESS_DRIVER', 'database');
define('SESS_SAVE_PATH', 'sessions');
define('APP_SESSION_COOKIE_SAME_SITE', 'Lax');

/**
 * Enables CSRF Protection
 */
define('APP_CSRF_PROTECTION', true);
