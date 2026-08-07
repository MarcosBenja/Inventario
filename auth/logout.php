<?php
session_start();
session_unset();
session_destroy();
header("Location: /inventario/auth/login.php");
exit;
