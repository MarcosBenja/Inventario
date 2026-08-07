<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id_producto = ?");
$stmt->execute([$id]);
$prod = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$prod) {
    header("Location: listar.php?err=Producto no encontrado");
    exit;
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id_categoria = $_POST['id_categoria'] ?? '';
    $existencia_minima = (int)($_POST['existencia_minima'] ?? 0);
    $estado = isset($_POST['estado']) ? 1 : 0;

    if ($codigo === '' || $nombre === '' || $id_categoria === '') {
        $error = "Codigo, nombre y categoria son obligatorios.";
    } else {
        $chk = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE codigo = ? AND id_producto != ?");
        $chk->execute([$codigo, $id]);
        if ($chk->fetchColumn() > 0) {
            $error = "Ya existe otro producto con ese codigo.";
        } else {
            // Nota: la existencia_actual NO se modifica aqui, solo por entradas/salidas
            $stmt = $pdo->prepare("UPDATE productos SET codigo=?, nombre=?, descripcion=?, id_categoria=?, existencia_minima=?, estado=? WHERE id_producto=?");
            $stmt->execute([$codigo, $nombre, $descripcion, $id_categoria, $existencia_minima, $estado, $id]);
            header("Location: listar.php?ok=1");
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-pencil"></i> Editar Producto</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:600px;">
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Codigo</label>
        <input type="text" name="codigo" class="form-control" value="<?= htmlspecialchars($prod['codigo']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($prod['nombre']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripcion</label>
        <textarea name="descripcion" class="form-control"><?= htmlspecialchars($prod['descripcion']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Categoria</label>
        <select name="id_categoria" class="form-select" required>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id_categoria'] ?>" <?= $c['id_categoria'] == $prod['id_categoria'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Existencia actual (solo lectura)</label>
        <input type="text" class="form-control" value="<?= $prod['existencia_actual'] ?>" disabled>
    </div>
    <div class="mb-3">
        <label class="form-label">Existencia minima</label>
        <input type="number" name="existencia_minima" class="form-control" min="0" value="<?= $prod['existencia_minima'] ?>">
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="estado" class="form-check-input" id="estado" <?= $prod['estado'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Activo</label>
    </div>
    <button class="btn btn-primary" type="submit">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
