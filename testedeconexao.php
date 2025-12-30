<?php
require_once "../src/Database.php";

try {
    $db = Database::connect();
    echo "✅ Conexão com a base de dados feita com sucesso.";
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage();
}
