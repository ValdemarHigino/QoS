<?php
require_once __DIR__ . "/../src/db.php";

if (!empty($_POST["music_title"]) && !empty($_POST["artist_id"])) {
    $stmt = $pdo->prepare(
        "INSERT INTO musics (title, artist_id) VALUES (?, ?)"
    );
    $stmt->execute([
        $_POST["music_title"],
        $_POST["artist_id"]
    ]);
}

header("Location: index.php");
exit;
