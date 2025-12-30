<?php

$host = getenv("DB_HOST") ?: "localhost";
$db   = getenv("DB_NAME") ?: "Playlist";
$user = getenv("DB_USER") ?: "postgres";
$pass = getenv("DB_PASS") ?: "123";

try {
    $pdo = new PDO(
        "pgsql:host=$host;dbname=$db",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
