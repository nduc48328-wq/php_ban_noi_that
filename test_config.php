<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Loading config...\n";
require_once __DIR__ . '/core/config.php';
echo "Config loaded.\n";

if (defined('BASE_URL')) {
    echo "BASE_URL is: " . BASE_URL;
} else {
    echo "BASE_URL is UNDEFINED.";
}
?>
