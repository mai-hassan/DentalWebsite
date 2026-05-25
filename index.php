<?php
// Show all errors during development
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start session first
session_start();

// Load config - Use absolute path
$configPath = __DIR__ . '/../app/config/config.php';
if (!file_exists($configPath)) {
    die("config.php not found at: " . $configPath);
}
require_once $configPath;

// Load core classes
require_once APPROOT . '/core/Database.php';
require_once APPROOT . '/core/Controller.php';
require_once APPROOT . '/core/App.php';

// Load helpers
require_once APPROOT . '/helpers/session_helper.php';

// Start router
$app = new App();