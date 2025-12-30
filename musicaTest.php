<?php

use PHPUnit\Framework\TestCase;

final class MusicTest extends TestCase
{
    public function testCriarMusica()
    {
        $pdo = new PDO(
            "pgsql:host=localhost;dbname=Playlist",
            "postgres",
            "123"
        );

        $artistId = $pdo->query(
            "INSERT INTO artists (name) VALUES ('Artista Teste') RETURNING id"
        )->fetchColumn();

        $stmt = $pdo->prepare(
            "INSERT INTO musics (title, artist_id) VALUES (?, ?) RETURNING id"
        );
        $stmt->execute(["Música Teste", $artistId]);
        $musicId = $stmt->fetchColumn();

        $this->assertIsNumeric($musicId);
    }
}
