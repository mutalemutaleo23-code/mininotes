<?php
// Database credentials — EDIT THESE for your environment or hosting panel.
$DB_HOST = 'sql308.infinityfree.com';
$DB_NAME = 'if0_40907076_keepme';
$DB_USER = 'if0_40907076';
$DB_PASS = 'qUBwvp7wbLiBN';

$dsn = "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // In production, avoid showing full errors. This is beginner-friendly so we show it here.
    die('Database connection failed: ' . $e->getMessage());
}
