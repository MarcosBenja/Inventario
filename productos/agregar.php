<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$categorias = $pdo->query("SELECT * FROM categorias WHERE estado = 1 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $id_categoria = $_POST['id_categoria'] ?? '';
    $existencia_minima = (int)($_POST['existencia_minima'] ?? 0);

    if ($codigo === '' || $nombre === '' || $id_categoria === '') {
        $error = "Codigo, nombre y categoria son obligatorios.";
    } else {
        // Validar que el codigo no este repetido
        $chk = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE codigo = ?");
        $chk->execute([$codigo]);
        if ($chk->fetchColumn() > 0) {
            $error = "Ya existe un producto con ese codigo.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, id_categoria, existencia_actual, existencia_minima, estado)
                                    VALUES (?, ?, ?, ?, 0, ?, 1)");
            $stmt->execute([$codigo, $nombre, $descripcion, $id_categoria, $existencia_minima]);
            header("Location: listar.php?ok=1");
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-plus-circle"></i> Nuevo Producto</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:600px;">
<form method="POST">
    <div class="mb-3">
        <label class="form-label">Codigo</label>
        <input type="text" name="codigo" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripcion</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Categoria</label>
        <select name="id_categoria" class="form-select" required>
            <option value="">Selecciona...</option>
            <?php foreach ($categorias as $c): ?>
                <option value="<?= $c['id_categoria'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Existencia minima</label>
        <input type="number" name="existencia_minima" class="form-control" min="0" value="0">
    </div>
    <small class="text-muted d-block mb-3">La existencia inicial se registra en 0. Usa el modulo de Entradas para ingresar stock.</small>
    <button class="btn btn-primary" type="submit">Guardar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
