<?php
declare(strict_types=1);

// Escapa el texto al mostrarlo en HTML.
function e(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Usa un destino fijo de la aplicación, por ejemplo 'panel.php'.
function redirigir(string $destino): void
{
    header('Location: ' . $destino);
    exit;
}

// Llama antes del HTML. Usa la misma clave que guardas en el login.
function protegerPagina(string $claveSesion = 'kebab_usuario', string $login = 'login.php'): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION[$claveSesion])) {
        redirigir($login);
    }
}

// Para archivos que solo reciben formularios POST.
function exigirPost(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido.');
    }
}

// Texto recortado y longitud en bytes. Devuelve null si falla.
function postTexto(string $campo, int $minimo = 1, ?int $maximo = null): ?string
{
    $valor = $_POST[$campo] ?? null;
    if (!is_string($valor)) {
        return null;
    }

    $texto = trim($valor);
    $longitud = strlen($texto);
    if ($longitud < $minimo || ($maximo !== null && $longitud > $maximo)) {
        return null;
    }

    return $texto;
}

// Entero con límites opcionales. Comprueba el error con === null.
function postEntero(string $campo, ?int $minimo = null, ?int $maximo = null): ?int
{
    $numero = filter_var($_POST[$campo] ?? null, FILTER_VALIDATE_INT);
    if (!is_int($numero) || ($minimo !== null && $numero < $minimo) ||
        ($maximo !== null && $numero > $maximo)) {
        return null;
    }

    return $numero;
}
