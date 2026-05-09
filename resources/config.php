<?php

ob_start(); // Output Buffering Start
session_start(); // Session Start
//session_destroy(); // Destroy Session

defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);

defined("TEMPLATE_FRONT") ? null : define("TEMPLATE_FRONT", __DIR__ . DS . "templates/front");
defined("TEMPLATE_BACK") ? null : define("TEMPLATE_BACK", __DIR__ . DS . "templates/back");


// ---------- DB credentials: local-dev override ----------
// If a local override file exists (gitignored, never deployed), use those.
// Otherwise fall through to the production Hostinger creds below.
$__local_cfg = __DIR__ . DS . "config.local.php";
if (file_exists($__local_cfg)) {
    require $__local_cfg;
}

defined("DB_HOST") ? null : define("DB_HOST", "localhost");
defined("DB_USER") ? null : define("DB_USER", "u525234982_cio");

defined("DB_PASS") ? null : define("DB_PASS", "Myhome031090");
defined("DB_NAME") ? null : define("DB_NAME", "u525234982_projman");

// Secondary DB — desktop-app license/activation data (read-only from website)
defined("DB_NAME_LICENSE") ? null : define("DB_NAME_LICENSE", "u525234982_StrucExData");

$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Lazy-init license DB connection — keep $connection_license = null if user lacks access.
$connection_license = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME_LICENSE);

require_once("functions.php");
require_once("registration.php");
