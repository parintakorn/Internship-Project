<?php
// Set ORACLE_USER, ORACLE_PASSWORD, ORACLE_CONNECT_STRING in your local environment.
$uname = getenv('ORACLE_USER');
$pass = getenv('ORACLE_PASSWORD');
$connectString = getenv('ORACLE_CONNECT_STRING');

date_default_timezone_set('Asia/Bangkok');

if (!$uname || !$pass || !$connectString) {
    http_response_code(500);
    error_log('Oracle database environment variables are not configured.');
    exit('Database configuration is missing. Please configure the local environment.');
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
