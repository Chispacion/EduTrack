<?php
// DB configuration placeholder - for future use
$DB_HOST = 'localhost';
$DB_NAME = 'edutrack';
$DB_USER = 'root';
$DB_PASS = '';

function get_db_connection() {
    global $DB_HOST, $DB_NAME, $DB_USER, $DB_PASS;
    try {
        return new PDO(
            "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
            $DB_USER,
            $DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        // En desarrollo, loguear el error
        error_log("DB Connection failed: " . $e->getMessage());
        return null;
    }
}