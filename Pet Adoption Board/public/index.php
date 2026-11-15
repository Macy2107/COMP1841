<?php

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

// Path to vendor
require __DIR__ . "/../vendor/autoload.php";

// Path to config
$config = require __DIR__ . '/../config/config.php';
