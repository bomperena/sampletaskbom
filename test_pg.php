<?php
$dsn = "pgsql:host=127.0.0.1;port=5432;dbname=postgres";
try {
    $pdo = new PDO($dsn, "postgres", "your_password", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    echo "Connected";
} catch (Exception $e) {
    echo $e->getMessage();
}