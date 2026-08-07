<?php
require_once __DIR__ . '/../includes/auth_check.php';
requiereAdmin();
require_once __DIR__ . '/../config/conexion.php';

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY id_usuario DESC")->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-people"></i> Usuarios</h3>
    <a href="agregar.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nuevo Usuario</a>
</div>
<?php if (isset($_GET['ok'])): ?><div class="alert alert-success">Operacion realizada correctamente.</div><?php endif; ?>
<?php if (isset($_GET['err'])): ?><div class="alert alert-danger"><?= htmlspecialchars($_GET['err']) ?></div><?php endif; ?>

<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Nombre</th><th>Usuario</th><th>Correo</th><th>Rol</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
        <tr>
            <td><?= htmlspecialchars($u['nombre_completo']) ?></td>
            <td><?= htmlspecialchars($u['usuario']) ?></td>
            <td><?= htmlspecialchars($u['correo']) ?></td>
            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u['rol']) ?></span></td>
            <td><?php if ($u['estado']): ?><span class="badge bg-success">Activo</span><?php else: ?><span class="badge bg-secondary">Inactivo</span><?php endif; ?></td>
            <td class="text-end">
                <a href="editar.php?id=<?= $u['id_usuario'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): ?>
                <a href="estado.php?id=<?= $u['id_usuario'] ?>" class="btn btn-sm btn-outline-warning" onclick="return confirm('¿Cambiar el estado de este usuario?')"><i class="bi bi-toggle2-on"></i></a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
