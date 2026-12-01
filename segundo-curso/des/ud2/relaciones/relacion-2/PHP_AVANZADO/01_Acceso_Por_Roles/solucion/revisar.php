<?php

declare(strict_types=1);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}
session_start();
if (!isset($_SESSION['correo'], $_SESSION['perfil'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/incidencias.php';
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || !array_key_exists($id, $incidencias)) {
    http_response_code(400);
    exit('Incidencia desconocida.');
}
$_SESSION['revisadas'] ??= [];
if (!in_array($id, $_SESSION['revisadas'], true)) {
    $_SESSION['revisadas'][] = $id;
}
header('Location: panel.php');
exit;
