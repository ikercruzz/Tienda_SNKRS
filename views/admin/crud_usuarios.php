<?php
require_once '../../utils/SessionHelper.php';
require_once '../../utils/SecurityHelper.php';
require_once '../../config/Database.php';
require_once '../../models/User.php';

SessionHelper::startSecureSession();

if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php?error=acceso_denegado");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$userModel = new User($db);

// Ahora getAll() trae 'rol_nombre' gracias al JOIN que hicimos antes
$usuarios = $userModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios | Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>
    <h2>Gestión de Usuarios (Panel de Control)</h2>
    <a href="../../public/dashboard.php"> ← Volver al Panel</a> | 
    <a href="crear_usuario.php" style="font-weight:bold; color:green;">+ Registrar Nuevo Usuario</a>
    <hr>

    <table border="1" style="width:100%; text-align:left; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #f2f2f2;">
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Acciones</th> </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?php echo $u['id']; ?></td>
                    <td><?php echo SecurityHelper::sanitize($u['nombre_completo']); ?></td>
                    <td><?php echo SecurityHelper::sanitize($u['correo']); ?></td>
                    <td><strong><?php echo strtoupper($u['rol_nombre']); ?></strong></td>
                    <td>
                        <a href="../../controllers/UserController.php?action=delete&id=<?php echo $u['id']; ?>" 
                           onclick="return confirm('¿Estás seguro de eliminar a este usuario?')"
                           style="color:red;">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>