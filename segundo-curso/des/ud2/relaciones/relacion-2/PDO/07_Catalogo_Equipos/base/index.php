<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/EquipoRepositorio.php';


function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
$error = '';
$equipos = [];
try {
    $repo = new EquipoRepositorio(conectar());
    $accion = (string) ($_POST['accion'] ?? '');
    $id = (int) $_POST['id'];
    if ($accion === 'crear') {
        $repo->crear(
            (string) ($_POST['nombre'] ?? ''),
            (int) ($_POST['unidades'] ?? '')
        );
    } elseif ($accion === 'stock') {
        $repo->actualizarUnidades($id, (int) $_POST['unidades']);
    } elseif ($accion === 'borrar') {
        $repo->eliminar($id);
    }

    $equipos = $repo->listar();
} catch (InvalidArgumentException $errorValidacion) {
    http_response_code(400);
    $error = $errorValidacion->getMessage();
} catch (PDOException $errorBD) {
    http_response_code(500);
    $error = 'No se pudo completar la operación. Revisa la conexión o los datos duplicados.';
}


// Completa las acciones POST y recupera el listado.
// Utiliza htmlspecialchars() para mostrar datos de la base de datos.
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Catálogo de equipos</title>
</head>

<body>
    <h1>Catálogo de equipos</h1>

    <h2>Crear equipos</h2>
    <form action="index.php" method="post">
        <input type="hidden" name="accion" value="crear">
        <input name="nombre" placeholder="Nombre" required>
        <input type="number" name="unidades" placeholder="Unidades" required>
        <button type="submit">Crear</button>
    </form>

    <h2>Listado</h2>
    <ul>
        <?php foreach ($equipos as $equipo): ?>
            <li>
                <?= h($equipo['nombre']) ?> | Unidades: <?= $equipo['unidades'] ?>
                <form action="index.php" method="post" style="display:inline">
                    <input type="hidden" name="accion" value="stock">
                    <input type="hidden" name="id" value="<?= (int) $equipo['id'] ?>">
                    <input name="unidades" value="<?= $equipo['unidades'] ?>" required>
                    <button type="submit">Actualizar Unidades</button>
                </form>
                <form action="index.php" method="post" style="display:inline">
                    <input type="hidden" name="accion" value="borrar">
                    <input type="hidden" name="id" value="<?= (int) $equipo['id'] ?>">
                    <button type="submit">Borrar</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</body>

</html>




<?php
