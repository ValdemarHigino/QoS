<?php

use PHPUnit\Framework\TestCase;

final class ArtistTest extends TestCase
{
    public function testCriarArtista()
    {
        $pdo = new PDO(
            "pgsql:host=localhost;dbname=Playlist",
            "postgres",
            "123"
        );

        $stmt = $pdo->prepare("INSERT INTO artists (name) VALUES (?) RETURNING id");
        $stmt->execute(["Teste Artista"]);
        $id = $stmt->fetchColumn();

        $this->assertIsNumeric($id);
    }
}
