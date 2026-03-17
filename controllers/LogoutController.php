<?php
// Incluimos el helper de sesiones para usar la lógica centralizada [cite: 74]
require_once '../utils/SessionHelper.php';

// Iniciar la sesión para poder destruirla
SessionHelper::startSecureSession();

// Destruir todas las variables de sesión y la cookie
SessionHelper::logout();

// Redirigir al login (index.php) inmediatamente
header("Location: ../public/index.php?mensaje=sesion_cerrada");


exit();

