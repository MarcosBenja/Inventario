<?php
// Funciones auxiliares reutilizables en todo el sistema

function limpiar($valor) {
    return htmlspecialchars(trim($valor), ENT_QUOTES, 'UTF-8');
}

function redirigir($url) {
    header("Location: $url");
    exit;
}

function mensajeAlerta($tipo, $texto) {
    // tipo: success, danger, warning, info
    echo "<div class='alert alert-$tipo alert-dismissible fade show' role='alert'>
            $texto
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}
