<?php

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
// The file is optional: Docker passes the same settings as environment variables
$dotenv->safeLoad();

// Dev environment error reporting
if ($_ENV['APP_ENV'] === 'DEV') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}
