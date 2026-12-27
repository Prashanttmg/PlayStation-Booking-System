
<?php

$databaseUrl = getenv("DATABASE_URL");

if (!$databaseUrl) {
    die("Database configuration missing.");
}

$url = parse_url($databaseUrl);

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
    die("Database connection failed.");
}

$conn->set_charset("utf8mb4");

?>
