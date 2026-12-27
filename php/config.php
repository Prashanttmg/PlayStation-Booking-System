
<?php
// Prevent accidental output from this file

$databaseUrl = getenv("DATABASE_URL");

if (!$databaseUrl) {
    error_log("DATABASE_URL environment variable is missing.");
    die("Database configuration missing.");
}

$url = parse_url($databaseUrl);

if (
    !$url ||
    empty($url['host']) ||
    empty($url['user']) ||
    !isset($url['pass']) ||
    empty($url['path'])
) {
    error_log("Invalid DATABASE_URL configuration.");
    die("Invalid database configuration.");
}

$host = $url['host'];
$user = urldecode($url['user']);
$password = urldecode($url['pass']);
$database = ltrim($url['path'], '/');
$port = $url['port'] ?? 3306;

$conn = new mysqli(
    $host,
    $user,
    $password,
    $database,
    $port
);

if ($conn->connect_error) {
    error_log($conn->connect_error);
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");
