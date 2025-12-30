<?php
require_once __DIR__ . "/../src/db.php";

/* LISTAGENS */
$artists = $pdo->query("SELECT * FROM artists ORDER BY name")->fetchAll();

$musics = $pdo->query("
    SELECT m.id, m.title, a.name AS artist
    FROM musics m
    JOIN artists a ON a.id = m.artist_id
    ORDER BY m.title
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Playlist Musical</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="app">
  <section class="card">

    <h1>🎵 Playlist Musical</h1>

    <!-- ARTISTA -->
    <form action="gravar_artista.php" method="post">
      <input type="text" name="artist_name" placeholder="Nome do artista" required>
      <button>Cadastrar Artista</button>
    </form>

    <!-- MÚSICA -->
    <form action="gravar_musica.php" method="post">
      <input type="text" name="music_title" placeholder="Nome da música" required>

      <select name="artist_id" required>
        <option value="">Selecione o artista</option>
        <?php foreach ($artists as $artist): ?>
          <option value="<?= $artist["id"] ?>">
            <?= htmlspecialchars($artist["name"]) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button>Cadastrar Música</button>
    </form>

    <h2>Artistas</h2>
    <ul>
      <?php foreach ($artists as $artist): ?>
        <li>
          <?= htmlspecialchars($artist["name"]) ?>
          <a href="apagar_artista.php?id=<?= $artist["id"] ?>">🗑</a>
        </li>
      <?php endforeach; ?>
    </ul>

    <h2>Músicas</h2>
    <ul>
      <?php foreach ($musics as $music): ?>
        <li>
          <?= htmlspecialchars($music["title"]) ?> —
          <strong><?= htmlspecialchars($music["artist"]) ?></strong>
          <a href="apagar_musica.php?id=<?= $music["id"] ?>">🗑</a>
        </li>
      <?php endforeach; ?>
    </ul>

  </section>
</main>

</body>
</html>
