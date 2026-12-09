<?php
/**
 * Shared MySQL connection.
 * Override these defaults with DB_HOST, DB_NAME, DB_USER, and DB_PASSWORD
 * environment variables when deploying outside a local XAMPP setup.
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: 'blood_donation_system';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPassword = getenv('DB_PASSWORD') ?: '';

$conn = new mysqli($dbHost, $dbUser, $dbPassword, $dbName);
$conn->set_charset('utf8mb4');
