<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cat) {
    header("Location: listar.php?err=Categoria no encontrada");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $estado = isset($_POST['estado']) ? 1 : 0;

    if ($nombre === '') {
        $error = "El nombre es obligatorio.";
    } else {
        $stmt = $pdo->prepare("UPDATE categorias SET nombre = ?, descripcion = ?, estado = ? WHERE id_categoria = ?");
        $stmt->execute([$nombre, $descripcion, $estado, $id]);
        header("Location: listar.php?ok=1");
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-pencil"></i> Editar Categoria</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:500px;">
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($cat['nombre']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripcion</label>
        <textarea name="descripcion" class="form-control"><?= htmlspecialchars($cat['descripcion']) ?></textarea>
    </div>
    <div class="form-check mb-3">
        <input type="checkbox" name="estado" class="form-check-input" id="estado" <?= $cat['estado'] ? 'checked' : '' ?>>
        <label class="form-check-label" for="estado">Activa</label>
    </div>
    <button class="btn btn-primary" type="submit">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
