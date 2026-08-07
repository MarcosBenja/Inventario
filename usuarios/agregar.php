<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $rol = $_POST['rol'] ?? 'Operador';

    if ($nombre_completo === '' || $usuario === '' || $correo === '' || $password === '') {
        $error = "Todos los campos son obligatorios.";
    } else {
        $chk = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ? OR correo = ?");
        $chk->execute([$usuario, $correo]);
        if ($chk->fetchColumn() > 0) {
            $error = "Ya existe un usuario con ese nombre de usuario o correo.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre_completo, usuario, correo, password, rol, estado) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$nombre_completo, $usuario, $correo, $hash, $rol]);
            header("Location: listar.php?ok=1");
            exit;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<h3><i class="bi bi-plus-circle"></i> Nuevo Usuario</h3>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-4" style="max-width:600px;">
<form method="POST">
    <div class="mb-3"><label class="form-label">Nombre completo</label><input type="text" name="nombre_completo" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Usuario</label><input type="text" name="usuario" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Correo</label><input type="email" name="correo" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Contraseña</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol" class="form-select">
            <option value="Operador">Operador</option>
            <option value="Administrador">Administrador</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Guardar</button>
    <a href="listar.php" class="btn btn-secondary">Cancelar</a>
</form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
