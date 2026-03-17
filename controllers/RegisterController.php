<?php
require_once '../config/Database.php';
require_once '../models/User.php';
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';

SessionHelper::startSecureSession(); // Agregado

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        die("Token de seguridad inválido.");
    }

    $database = new Database();
    $db = $database->getConnection();
    $userModel = new User($db);

    $nombre = SecurityHelper::sanitize($_POST['nombre']);
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    // ROL CLIENTE = 2 (según tu tabla de roles)
    if ($userModel->create($nombre, $correo, $pass, 2)) {
        header("Location: ../public/index.php?res=registro_exitoso");
    } else {
        header("Location: ../public/registro.php?error=1");
    }
    exit();
}