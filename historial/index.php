<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/conexion.php';

$tipo = $_GET['tipo'] ?? '';
$buscar = trim($_GET['buscar'] ?? '');

$sqlEntradas = "SELECT 'Entrada' AS tipo, e.fecha, p.codigo, p.nombre AS producto, e.cantidad, e.motivo, u.nombre_completo
                FROM entradas e
                INNER JOIN productos p ON e.id_producto = p.id_producto
                INNER JOIN usuarios u ON e.id_usuario = u.id_usuario";

$sqlSalidas = "SELECT 'Salida' AS tipo, s.fecha, p.codigo, p.nombre AS producto, s.cantidad, s.motivo, u.nombre_completo
               FROM salidas s
               INNER JOIN productos p ON s.id_producto = p.id_producto
               INNER JOIN usuarios u ON s.id_usuario = u.id_usuario";

if ($tipo === 'Entrada') {
    $sql = $sqlEntradas;
} elseif ($tipo === 'Salida') {
    $sql = $sqlSalidas;
} else {
    $sql = "$sqlEntradas UNION ALL $sqlSalidas";
}

$sql = "SELECT * FROM ($sql) AS movimientos WHERE 1=1";
$params = [];
if ($buscar !== '') {
    $sql .= " AND (producto LIKE ? OR codigo LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}
$sql .= " ORDER BY fecha DESC LIMIT 200";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-clock-history"></i> Historial de Movimientos</h3>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar producto..." value="<?= htmlspecialchars($buscar) ?>">
    </div>
    <div class="col-md-3">
        <select name="tipo" class="form-select">
            <option value="">Todos los movimientos</option>
            <option value="Entrada" <?= $tipo === 'Entrada' ? 'selected' : '' ?>>Solo Entradas</option>
            <option value="Salida" <?= $tipo === 'Salida' ? 'selected' : '' ?>>Solo Salidas</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Filtrar</button>
    </div>
</form>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Tipo</th><th>Fecha</th><th>Producto</th><th>Cantidad</th><th>Motivo</th><th>Responsable</th></tr></thead>
    <tbody>
        <?php foreach ($movimientos as $m): ?>
        <tr>
            <td>
                <?php if ($m['tipo'] === 'Entrada'): ?>
                    <span class="badge bg-success">Entrada</span>
                <?php else: ?>
                    <span class="badge bg-danger">Salida</span>
                <?php endif; ?>
            </td>
            <td><?= date('d/m/Y H:i', strtotime($m['fecha'])) ?></td>
            <td><?= htmlspecialchars($m['codigo'] . ' - ' . $m['producto']) ?></td>
            <td><?= $m['cantidad'] ?></td>
            <td><?= htmlspecialchars($m['motivo']) ?></td>
            <td><?= htmlspecialchars($m['nombre_completo']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($movimientos)): ?><tr><td colspan="6" class="text-center text-muted">No hay movimientos registrados.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
