<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/conexion.php';

$sql = "SELECT e.*, p.nombre AS nombre_producto, p.codigo, u.nombre_completo
        FROM entradas e
        INNER JOIN productos p ON e.id_producto = p.id_producto
        INNER JOIN usuarios u ON e.id_usuario = u.id_usuario
        ORDER BY e.fecha DESC LIMIT 100";
$entradas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-arrow-down-circle"></i> Entradas de Inventario</h3>
    <a href="agregar.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Registrar Entrada</a>
</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Entrada registrada correctamente.</div><?php endif; ?>
<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Fecha</th><th>Producto</th><th>Cantidad</th><th>Motivo</th><th>Responsable</th></tr></thead>
    <tbody>
        <?php foreach ($entradas as $e): ?>
        <tr>
            <td><?= date('d/m/Y H:i', strtotime($e['fecha'])) ?></td>
            <td><?= htmlspecialchars($e['codigo'] . ' - ' . $e['nombre_producto']) ?></td>
            <td><span class="badge bg-success">+<?= $e['cantidad'] ?></span></td>
            <td><?= htmlspecialchars($e['motivo']) ?></td>
            <td><?= htmlspecialchars($e['nombre_completo']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($entradas)): ?><tr><td colspan="5" class="text-center text-muted">No hay entradas registradas.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
