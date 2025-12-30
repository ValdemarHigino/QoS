<?php
require_once __DIR__ . "/../src/db.php";

if (!empty($_POST["artist_name"])) {
    $stmt = $pdo->prepare("INSERT INTO artists (name) VALUES (?)");
    $stmt->execute([$_POST["artist_name"]]);
}

header("Location: index.php");
exit;
