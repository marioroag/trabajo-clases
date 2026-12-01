<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['correo'], $_SESSION['perfil'])) {
    header('Location: login.php');
    exit;
}
if ($_SESSION['perfil'] !== 'coordinacion') {
    http_response_code(403);
    exit('Acceso denegado.');
}
require_once __DIR__ . '/incidencias.php';
$revisadas = array_filter($_SESSION['revisadas'] ?? [], fn($id) => array_key_exists($id, $incidencias));
$numeroRevisadas = count(array_unique($revisadas));
$pendientes = count($incidencias) - $numeroRevisadas;
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Informe</title>
</head>

<body>
    <h1>Informe de incidencias</h1>
    <p>Revisadas: <?= $numeroRevisadas ?></p>
    <p>Pendientes: <?= $pendientes ?></p><a href="panel.php">Volver al panel</a>
</body>

</html>