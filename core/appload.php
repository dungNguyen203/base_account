<?php
defined('APPPATH') OR die('Không được quyền truy cập phần này');

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Load config files
require_once CONFIGPATH . DIRECTORY_SEPARATOR . 'database.php';
require_once CONFIGPATH . DIRECTORY_SEPARATOR . 'config.php';
require_once CONFIGPATH . DIRECTORY_SEPARATOR . 'email.php';
require_once CONFIGPATH . DIRECTORY_SEPARATOR . 'autoload.php';

// Load libraries and core
require_once LIBPATH . DIRECTORY_SEPARATOR . 'database.php';
require_once COREPATH . DIRECTORY_SEPARATOR . 'base.php';

// Autoload modules
if (isset($autoload) && is_array($autoload)) {
    foreach ($autoload as $type => $list_auto) {
        if (!empty($list_auto)) {
            foreach ($list_auto as $name) {
                load($type, $name);
            }
        }
    }
}

// Connect to database
if (isset($db) && is_array($db)) {
    db_connect($db);
} else {
    die('Thiếu cấu hình kết nối cơ sở dữ liệu.');
}

// Load router
require_once COREPATH . DIRECTORY_SEPARATOR . 'router.php';
