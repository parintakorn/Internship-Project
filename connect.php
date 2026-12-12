<?php
$configFile = __DIR__ . '/config.local.php';

if (!is_file($configFile)) {
    http_response_code(500);
    error_log('Missing config.local.php. Copy config.local.example.php and fill in local credentials.');
    exit('Database configuration is missing. See README for setup instructions.');
}

$dbConfig = require $configFile;
$uname = $dbConfig['username'] ?? '';
$pass = $dbConfig['password'] ?? '';
$connectString = $dbConfig['connect_string'] ?? '';

date_default_timezone_set('Asia/Bangkok');

if (!$uname || !$pass || !$connectString) {
    http_response_code(500);
    error_log('Oracle database configuration is incomplete.');
    exit('Database configuration is incomplete. Check config.local.php.');
}

$conn = oci_connect($uname, $pass, $connectString, 'UTF8');

if (!$conn) {
    $e = oci_error();
    error_log('Oracle connection failed: ' . ($e['message'] ?? 'Unknown error'));
    http_response_code(500);
    exit('Database connection failed. Check the server logs.');
}

$timezoneSql = "ALTER SESSION SET TIME_ZONE = 'Asia/Bangkok'";
$timezoneStatement = oci_parse($conn, $timezoneSql);
if ($timezoneStatement) {
    oci_execute($timezoneStatement);
}
?>
