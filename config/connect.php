<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Configuration
$local = true;

if ($local) {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbName = 'vinkushal';
    $site = "http://localhost/office_php_project/jinkushal/";
} else {
    $host = 'localhost';
    $username = 'u427250797_jinkushal';
    $password = 'Jinkushal@shri1';
    $dbName = 'u427250797_jinkushal';
    $site = 'https://constant-mediumpurple-falcon-14.hostingersite.com/';
}

// Make `$site` global
global $site;

// Create Database Connection
$conn = new mysqli($host, $username, $password, $dbName);

// Check Connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set Character Encoding to UTF-8MB4
$conn->set_charset("utf8mb4");
?>
