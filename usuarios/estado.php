<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

// Un administrador no puede desactivarse a si mismo
if ($id == $_SESSION['id_usuario']) {
    header("Location: listar.php?err=" . urlencode("No puedes cambiar tu propio estado."));
    exit;
}

$stmt = $pdo->prepare("UPDATE usuarios SET estado = NOT estado WHERE id_usuario = ?");
$stmt->execute([$id]);
header("Location: listar.php?ok=1");
exit;
