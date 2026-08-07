<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$u) {
    header("Location: listar.php?err=Usuario no encontrado");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $rol = $_POST['rol'] ?? 'Operador';
    $password = $_POST['password'] ?? '';

    if ($nombre_completo === '' || $correo === '') {
        $error = "Nombre y correo son obligatorios.";
    } else {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo=?, correo=?, rol=?, password=? WHERE id_usuario=?");
            $stmt->execute([$nombre_completo, $correo, $rol, $hash, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre_completo=?, correo=?, rol=? WHERE id_usuario=?");
            $stmt->execute([$nombre_completo, $correo, $rol, $id]);
        }
        header("Location: listar.php?ok=1");
        exit;
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-pencil"></i> Editar Usuario</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:600px;">
<form method="POST">
    <div class="mb-3"><label class="form-label">Nombre completo</label><input type="text" name="nombre_completo" class="form-control" value="<?= htmlspecialchars($u['nombre_completo']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Usuario</label><input type="text" class="form-control" value="<?= htmlspecialchars($u['usuario']) ?>" disabled></div>
    <div class="mb-3"><label class="form-label">Correo</label><input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($u['correo']) ?>" required></div>
    <div class="mb-3"><label class="form-label">Nueva contraseña (dejar en blanco para no cambiarla)</label><input type="password" name="password" class="form-control"></div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select">
            <option value="Operador" <?= $u['rol'] === 'Operador' ? 'selected' : '' ?>>Operador</option>
            <option value="Administrador" <?= $u['rol'] === 'Administrador' ? 'selected' : '' ?>>Administrador</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
