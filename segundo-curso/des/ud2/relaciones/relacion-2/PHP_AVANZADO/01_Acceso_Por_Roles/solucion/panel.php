<?php

declare(strict_types=1);
session_start();
if (!isset($_SESSION['correo'], $_SESSION['perfil'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/incidencias.php';
$revisadas = $_SESSION['revisadas'] ?? [];
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Panel</title>
</head>

<body>
    <h1>Incidencias del centro</h1>
    <p>Hola, <?= e((string)$_SESSION['nombre']) ?> (<?= e((string)$_SESSION['perfil']) ?>).</p>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Aula</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php foreach ($incidencias as $id => $incidencia): $hecha = in_array((int)$id, $revisadas, true); ?>
            <tr>
                <td><?= (int)$id ?></td>
                <td><?= e($incidencia['aula']) ?></td>
                <td><?= e($incidencia['descripcion']) ?></td>
                <td><?= $hecha ? 'Revisada' : 'Pendiente' ?></td>
                <td>
                    <?php if (!$hecha): ?><form action="revisar.php" method="post"><input type="hidden" name="id" value="<?= (int)$id ?>"><button>Marcar como revisada</button></form><?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php if ($_SESSION['perfil'] === 'coordinacion'): ?><p><a href="informe.php">Ver informe</a></p><?php endif; ?>
    <form action="logout.php" method="post"><button>Cerrar sesión</button></form>
</body>

</html>