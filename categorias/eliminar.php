<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

// Verificar que no tenga productos asociados
$stmt = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE id_categoria = ?");
$stmt->execute([$id]);
$tieneProductos = $stmt->fetchColumn();

if ($tieneProductos > 0) {
    header("Location: listar.php?err=" . urlencode("No se puede eliminar: la categoria tiene productos asociados."));
    exit;
}

$stmt = $pdo->prepare("DELETE FROM categorias WHERE id_categoria = ?");
$stmt->execute([$id]);
header("Location: listar.php?ok=1");
exit;
