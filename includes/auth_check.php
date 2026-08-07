<?php
// Proteccion de sesion: se debe incluir al inicio de TODA pagina interna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) {
    header("Location: /inventario/auth/login.php");
    exit;
}

// Funcion para restringir paginas solo al Administrador
function requiereAdmin() {
    if ($_SESSION['rol'] !== 'Administrador') {
        header("Location: /inventario/index.php?error=acceso");
        exit;
    }
}
