<?php
// Este archivo se incluye dentro de paginas ya protegidas (usa $_SESSION)
$rolActual = $_SESSION['rol'] ?? '';
$pagina = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="/inventario/index.php"><i class="bi bi-box-seam"></i> Inventario</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuPrincipal">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="/inventario/index.php"><i class="bi bi-speedometer2"></i> Panel</a>
        </li>
        <?php if ($rolActual === 'Administrador'): ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/categorias/listar.php"><i class="bi bi-tags"></i> Categorias</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/productos/listar.php"><i class="bi bi-box"></i> Productos</a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/entradas/listar.php"><i class="bi bi-arrow-down-circle"></i> Entradas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/salidas/listar.php"><i class="bi bi-arrow-up-circle"></i> Salidas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/historial/index.php"><i class="bi bi-clock-history"></i> Historial</a>
        </li>
        <?php if ($rolActual === 'Administrador'): ?>
        <li class="nav-item">
          <a class="nav-link" href="/inventario/usuarios/listar.php"><i class="bi bi-people"></i> Usuarios</a>
        </li>
        <?php endif; ?>
      </ul>
      <span class="navbar-text text-light me-3">
        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nombre_completo'] ?? '') ?> (<?= htmlspecialchars($rolActual) ?>)
      </span>
      <a href="/inventario/auth/logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</a>
    </div>
  </div>
</nav>
<div class="container-fluid px-4">
