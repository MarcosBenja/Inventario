<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/conexion.php';

$sql = "SELECT s.*, p.nombre AS nombre_producto, p.codigo, u.nombre_completo
        FROM salidas s
        INNER JOIN productos p ON s.id_producto = p.id_producto
        INNER JOIN usuarios u ON s.id_usuario = u.id_usuario
        ORDER BY s.fecha DESC LIMIT 100";
$salidas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-arrow-up-circle"></i> Salidas de Inventario</h3>
    <a href="agregar.php" class="btn btn-danger"><i class="bi bi-plus-circle"></i> Registrar Salida</a>
</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Salida registrada correctamente.</div><?php endif; ?>
<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Fecha</th><th>Producto</th><th>Cantidad</th><th>Motivo</th><th>Responsable</th></tr></thead>
    <tbody>
        <?php foreach ($salidas as $s): ?>
        <tr>
            <td><?= date('d/m/Y H:i', strtotime($s['fecha'])) ?></td>
            <td><?= htmlspecialchars($s['codigo'] . ' - ' . $s['nombre_producto']) ?></td>
            <td><span class="badge bg-danger">-<?= $s['cantidad'] ?></span></td>
            <td><?= htmlspecialchars($s['motivo']) ?></td>
            <td><?= htmlspecialchars($s['nombre_completo']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($salidas)): ?><tr><td colspan="5" class="text-center text-muted">No hay salidas registradas.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
