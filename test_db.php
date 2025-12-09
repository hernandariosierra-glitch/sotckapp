<?php
require __DIR__ . "/app/config/Database.php";

use App\Config\Database;

$pdo = Database::getConnection();

echo "<h3>Base de datos REAL:</h3>";
echo $pdo->query("SELECT DATABASE()")->fetchColumn();

echo "<h3>Columnas REALES de productos:</h3>";

$stmt = $pdo->query("SHOW COLUMNS FROM productos");
foreach ($stmt as $col) {
    echo $col['Field'] . "<br>";
}
