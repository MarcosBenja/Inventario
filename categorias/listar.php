<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $stmt = $pdo->prepare("SELECT * FROM categorias WHERE nombre LIKE ? ORDER BY id_categoria DESC");
    $stmt->execute(["%$buscar%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM categorias ORDER BY id_categoria DESC");
}
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-tags"></i> Categorias</h3>
    <a href="agregar.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nueva Categoria</a>
</div>

<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Operacion realizada correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['err']) ?></div>
<?php endif; ?>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar categoria..." value="<?= htmlspecialchars($buscar) ?>">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i> Buscar</button>
    </div>
</form>

<div class="card p-3">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripcion</th>
            <th>Estado</th>
            <th class="text-end">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categorias as $cat): ?>
        <tr>
            <td><?= $cat['id_categoria'] ?></td>
            <td><?= htmlspecialchars($cat['nombre']) ?></td>
            <td><?= htmlspecialchars($cat['descripcion']) ?></td>
            <td>
                <?php if ($cat['estado']): ?>
                    <span class="badge bg-success">Activa</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Inactiva</span>
                <?php endif; ?>
            </td>
            <td class="text-end">
                <a href="editar.php?id=<?= $cat['id_categoria'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <a href="eliminar.php?id=<?= $cat['id_categoria'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta categoria?')"><i class="bi bi-trash"></i></a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($categorias)): ?>
            <tr><td colspan="5" class="text-center text-muted">No hay categorias registradas.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
