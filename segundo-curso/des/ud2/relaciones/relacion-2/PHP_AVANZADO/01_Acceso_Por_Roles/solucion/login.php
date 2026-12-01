<?php

declare(strict_types=1);
session_start();
require_once __DIR__ . '/usuarios.php';
if (isset($_SESSION['correo'], $_SESSION['perfil'])) {
    header('Location: panel.php');
    exit;
}
$error = '';
$correo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = strtolower(trim((string)($_POST['correo'] ?? '')));
    $clave = (string)($_POST['clave'] ?? '');
    $usuarios = obtenerUsuarios();
    if (
        $correo !== '' && $clave !== '' && isset($usuarios[$correo])
        && password_verify($clave, $usuarios[$correo]['hash'])
    ) {
        session_regenerate_id(true);
        $_SESSION['nombre'] = $usuarios[$correo]['nombre'];
        $_SESSION['correo'] = $correo;
        $_SESSION['perfil'] = $usuarios[$correo]['perfil'];
        $_SESSION['revisadas'] = [];
        header('Location: panel.php');
        exit;
    }
    $error = 'Datos de acceso incorrectos.';
}
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Acceso</title>
</head>

<body>
    <h1>Acceso al panel de incidencias</h1>
    <?php if ($error !== ''): ?><p role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post">
        <label>Correo <input type="email" name="correo" value="<?= e($correo) ?>" required></label>
        <label>Contraseña <input type="password" name="clave" required></label>
        <button type="submit">Entrar</button>
    </form>
</body>

</html>