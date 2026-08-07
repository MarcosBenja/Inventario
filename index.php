<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/conexion.php';

// Consultas para las tarjetas del panel
$totalCategorias = $pdo->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
$totalProductos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$productosActivos = $pdo->query("SELECT COUNT(*) FROM productos WHERE estado = 1")->fetchColumn();
$productosInactivos = $pdo->query("SELECT COUNT(*) FROM productos WHERE estado = 0")->fetchColumn();
$productosAgotados = $pdo->query("SELECT COUNT(*) FROM productos WHERE existencia_actual = 0")->fetchColumn();
$productosBajos = $pdo->query("SELECT COUNT(*) FROM productos WHERE existencia_actual > 0 AND existencia_actual <= existencia_minima")->fetchColumn();
$totalEntradas = $pdo->query("SELECT COUNT(*) FROM entradas")->fetchColumn();
$totalSalidas = $pdo->query("SELECT COUNT(*) FROM salidas")->fetchColumn();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

if (isset($_GET['error']) && $_GET['error'] === 'acceso') {
    echo "<div class='alert alert-warning'>No tienes permiso para acceder a esa seccion.</div>";
}
?>

<h3 class="mb-4"><i class="bi bi-speedometer2"></i> Panel Principal</h3>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Total de Categorias</small>
            <h3><?= $totalCategorias ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Total de Productos</small>
            <h3><?= $totalProductos ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Productos Activos</small>
            <h3 class="text-success"><?= $productosActivos ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Productos Inactivos</small>
            <h3 class="text-secondary"><?= $productosInactivos ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Productos Agotados</small>
            <h3 class="text-danger"><?= $productosAgotados ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Existencia Baja</small>
            <h3 class="text-warning"><?= $productosBajos ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Entradas Registradas</small>
            <h3 class="text-primary"><?= $totalEntradas ?></h3>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3">
            <small class="text-muted">Salidas Registradas</small>
            <h3 class="text-info"><?= $totalSalidas ?></h3>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
