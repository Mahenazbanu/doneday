<?php
// DoneDay - database connection (PRODUCTION on InfinityFree).
// Fill the 4 values below using the MySQL Databases page of your
// InfinityFree control panel. Keep this file private.

date_default_timezone_set("Asia/Kolkata");

$DB_HOST = "PUT_MYSQL_HOST_HERE";      // e.g. sql123.infinityfree.com
$DB_NAME = "PUT_DATABASE_NAME_HERE";   // e.g. if0_12345678_doneday
$DB_USER = "PUT_DB_USERNAME_HERE";     // e.g. if0_12345678
$DB_PASS = "PUT_DB_PASSWORD_HERE";

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    // Keep the database clock on India time so "Today" rolls over correctly.
    $pdo->exec("SET time_zone = \x27+05:30\x27");
} catch (PDOException $e) {
    error_log("DB connection failed: " . $e->getMessage());
    http_response_code(500);
    exit("Unable to connect to the database.");
}
