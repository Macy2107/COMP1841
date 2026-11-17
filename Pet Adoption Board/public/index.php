<?php
session_start();
ini_set("display_errors", 1);
error_reporting(E_ALL);

require __DIR__ . "/../vendor/autoload.php";

$config = require __DIR__ . "/../config/config.php";
define("BASE_URL", $config["base_url"]);

function e($text) { return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8"); }

// image_url() and media_html()
require __DIR__ . "/../app/helpers.php";

(new App\Core\App())->run();
