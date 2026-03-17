<?php
require_once '../config/Database.php';
require_once '../models/User.php';
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';

SessionHelper::startSecureSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        header("Location: ../public/index.php?error=csrf");
        exit();
    }

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $database = new Database();
    $db = $database->getConnection();
    $userModel = new User($db);

    $user = $userModel->findByEmail($email);

    if ($user) {
        if ($user['intentos_fallidos'] >= 5) {
            header("Location: ../public/index.php?error=bloqueado");
            exit();
        }

        if (password_verify($password, $user['password_hash'])) {
            $userModel->updateAttempts($user['id'], 0);
            
            // CAMBIO AQUÍ: Usamos 'rol_nombre' que viene del INNER JOIN
            SessionHelper::login($user['id'], $user['nombre_completo'], $user['rol_nombre']);
            
            header("Location: ../public/dashboard.php");
            exit();
        } else {
            $nuevo_conteo = $user['intentos_fallidos'] + 1;
            $userModel->updateAttempts($user['id'], $nuevo_conteo);
            header("Location: ../public/index.php?error=incorrecto");
            exit();
        }
    } else {
        header("Location: ../public/index.php?error=no_existe");
        exit();
    }
}