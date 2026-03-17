<?php
require_once '../config/Database.php';
require_once '../models/User.php';
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';

SessionHelper::startSecureSession();

// SEGURIDAD: Solo el admin puede operar este controlador
if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../public/index.php?error=no_autorizado");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);

$action = $_GET['action'] ?? '';

// LÓGICA PARA CREAR USUARIO
if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validar Token CSRF
    if (!isset($_POST['csrf_token']) || !SecurityHelper::validateCSRFToken($_POST['csrf_token'])) {
        die("Error de seguridad: Token no válido.");
    }

    $nombre = SecurityHelper::sanitize($_POST['nombre']);
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    // IMPORTANTE: Asegúrate de que en crear_usuario.php los valores sean 1 o 2
    $rol_id = $_POST['rol']; 

    // Encriptar contraseña
    $hash = password_hash($password, PASSWORD_BCRYPT);

    if ($userModel->create($nombre, $correo, $hash, $rol_id)) {
        header("Location: ../views/admin/crud_usuarios.php?success=creado");
        exit();
    } else {
        header("Location: ../views/admin/crear_usuario.php?error=fallo");
        exit();
    }
}

// LÓGICA PARA ELIMINAR USUARIO
if ($action === 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Evitar que el admin se elimine a sí mismo
    if ($id == $_SESSION['user_id']) {
        header("Location: ../views/admin/crud_usuarios.php?error=auto_eliminar");
        exit();
    }

    if ($userModel->delete($id)) {
        header("Location: ../views/admin/crud_usuarios.php?success=eliminado");
        exit();
    }
}