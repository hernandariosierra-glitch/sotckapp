<?php
// index.php - Router principal
declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

require __DIR__ . '/vendor/autoload.php';

use App\Repositories\ProductoRepository;
use App\Repositories\ClienteRepository;
use App\Repositories\GrupoRepository;
use App\Repositories\SubGrupoRepository;

use App\Controllers\ProductoController;
use App\Controllers\ClienteController;
use App\Controllers\GrupoController;
use App\Controllers\SubGrupoController;

// =========================
// CONEXIÓN PDO
// =========================
$dsn = "mysql:host=localhost;dbname=stockapp;charset=utf8mb4";
$user = "root";
$pass = "";

try {
    $db = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("Error al conectar con la base de datos: " . $e->getMessage());
}

// =========================
// REPOSITORIOS
// =========================
$repoProductos = new ProductoRepository($db);
$repoClientes  = new ClienteRepository($db);
$repoGrupos    = new GrupoRepository($db);
$repoSubGrupos = new SubGrupoRepository($db);

// =========================
// ROUTING
// =========================
$controller = strtolower($_GET['controller'] ?? 'producto');
$action     = strtolower($_GET['action'] ?? 'index');

$map = [

    "producto" => function() use ($repoProductos) {
        return new ProductoController($repoProductos);
    },

    "cliente" => function() use ($repoClientes) {
        return new ClienteController($repoClientes);
    },

    "grupo" => function() use ($repoGrupos) {
        return new GrupoController($repoGrupos);
    },

    "subgrupo" => function() use ($repoSubGrupos, $repoGrupos) {
        return new SubGrupoController($repoSubGrupos, $repoGrupos);
    },

];

// Controlador existe?
if (!isset($map[$controller])) {
    die("❌ Controlador '$controller' no existe.");
}

$ctrl = $map[$controller]();

// Acción existe?
if (!method_exists($ctrl, $action)) {
    die("❌ Acción '$action' no existe en '$controller'.");
}

$ctrl->$action();
