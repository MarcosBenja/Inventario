<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/conexion.php';

$productos = $pdo->query("SELECT * FROM productos WHERE estado = 1 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_producto = $_POST['id_producto'] ?? '';
    $cantidad = (int)($_POST['cantidad'] ?? 0);
    $motivo = trim($_POST['motivo'] ?? '');
    $id_usuario = $_SESSION['id_usuario'];

    if ($id_producto === '' || $cantidad <= 0) {
        $error = "Selecciona un producto e ingresa una cantidad mayor que cero.";
    } else {
        // Verificar que el producto siga activo
        $chk = $pdo->prepare("SELECT estado FROM productos WHERE id_producto = ?");
        $chk->execute([$id_producto]);
        $prodEstado = $chk->fetchColumn();

        if ($prodEstado != 1) {
            $error = "El producto seleccionado esta inactivo.";
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("INSERT INTO entradas (id_producto, cantidad, motivo, id_usuario) VALUES (?, ?, ?, ?)");
                $stmt->execute([$id_producto, $cantidad, $motivo, $id_usuario]);

                $upd = $pdo->prepare("UPDATE productos SET existencia_actual = existencia_actual + ? WHERE id_producto = ?");
                $upd->execute([$cantidad, $id_producto]);

                $pdo->commit();
                header("Location: listar.php?ok=1");
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Ocurrio un error al registrar la entrada.";
            }
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-arrow-down-circle"></i> Registrar Entrada</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:600px;">
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Producto</label>
        <select name="id_producto" class="form-select" required>
            <option value="">Selecciona...</option>
            <?php foreach ($productos as $p): ?>
                <option value="<?= $p['id_producto'] ?>"><?= htmlspecialchars($p['codigo'] . ' - ' . $p['nombre']) ?> (Existencia: <?= $p['existencia_actual'] ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Cantidad</label>
        <input type="number" name="cantidad" class="form-control" min="1" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Motivo</label>
        <input type="text" name="motivo" class="form-control" placeholder="Ej: Compra a proveedor">
    </div>
    <input type="hidden" name="fecha_mostrar" value="<?= date('Y-m-d H:i') ?>">
    <p class="text-muted">Usuario responsable: <strong><?= htmlspecialchars($_SESSION['nombre_completo']) ?></strong> (se asigna automaticamente)</p>
    <button class="btn btn-success" type="submit">Registrar Entrada</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
