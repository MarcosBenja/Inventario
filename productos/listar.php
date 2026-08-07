<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$buscar = trim($_GET['buscar'] ?? '');
$filtroCategoria = $_GET['categoria'] ?? '';
$filtroEstado = $_GET['estado'] ?? '';

$sql = "SELECT p.*, c.nombre AS nombre_categoria FROM productos p
        INNER JOIN categorias c ON p.id_categoria = c.id_categoria WHERE 1=1";
$params = [];

if ($buscar !== '') {
    $sql .= " AND (p.nombre LIKE ? OR p.codigo LIKE ?)";
    $params[] = "%$buscar%";
    $params[] = "%$buscar%";
}
if ($filtroCategoria !== '') {
    $sql .= " AND p.id_categoria = ?";
    $params[] = $filtroCategoria;
}
if ($filtroEstado !== '') {
    $sql .= " AND p.estado = ?";
    $params[] = $filtroEstado;
}
$sql .= " ORDER BY p.id_producto DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categorias = $pdo->query("SELECT * FROM categorias WHERE estado = 1 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-box"></i> Productos</h3>
    <a href="agregar.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo Producto</a>
</div>

<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Operacion realizada correctamente.</div><?php endif; ?>
<?php if (isset($_GET['err'])): ?><div class="alert alert-danger"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre o codigo..." value="<?= htmlspecialchars($buscar) ?>">
    </div>
    <div class="col-md-3">
        <select name="categoria" class="form-select">
            <option value="">Todas las categorias</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id_categoria'] ?>" <?= $filtroCategoria == $c['id_categoria'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            <option value="1" <?= $filtroEstado === '1' ? 'selected' : '' ?>>Activo</option>
            <option value="0" <?= $filtroEstado === '0' ? 'selected' : '' ?>>Inactivo</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Filtrar</button>
    </div>
</form>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>Codigo</th><th>Nombre</th><th>Categoria</th><th>Existencia</th><th>Minima</th><th>Estado</th><th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productos as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['codigo']) ?></td>
            <td><?= htmlspecialchars($p['nombre']) ?></td>
            <td><?= htmlspecialchars($p['nombre_categoria']) ?></td>
            <td>
                <?= $p['existencia_actual'] ?>
                <?php if ($p['existencia_actual'] == 0): ?>
                    <span class="badge bg-danger">Agotado</span>
                <?php elseif ($p['existencia_actual'] <= $p['existencia_minima']): ?>
                    <span class="badge bg-warning text-dark">Existencia baja</span>
                <?php endif; ?>
            </td>
            <td><?= $p['existencia_minima'] ?></td>
            <td>
                <?php if ($p['estado']): ?><span class="badge bg-success">Activo</span>
                <?php else: ?><span class="badge bg-secondary">Inactivo</span><?php endif; ?>
            </td>
            <td class="text-end">
                <a href="editar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="eliminar.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este producto?')"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($productos)): ?>
            <tr><td colspan="7" class="text-center text-muted">No hay productos registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
