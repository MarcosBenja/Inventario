<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("DELETE FROM productos WHERE id_producto = ?");
try {
    $stmt->execute([$id]);
    header("Location: listar.php?ok=1");
} catch (PDOException $e) {
    header("Location: listar.php?err=" . urlencode("No se puede eliminar: el producto tiene movimientos registrados."));
}
exit;
