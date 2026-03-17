<?php
require_once '../../utils/SessionHelper.php';
require_once '../../utils/SecurityHelper.php';
SessionHelper::startSecureSession();

if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php?error=acceso_denegado");
    exit();
}
$token = SecurityHelper::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario | Sneaker Store</title>
</head>
<body>
    <h2>Registrar Nuevo Usuario</h2>
    <form action="../../controllers/UserController.php?action=create" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
        
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>
        
        <label>Correo:</label><br>
        <input type="email" name="correo" required><br><br>
        
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br><br>
        
        <label>Rol:</label><br>
        <select name="rol">
            <option value="2">Cliente</option>
            <option value="1">Administrador</option>
            
        </select><br><br>
        
        <button type="submit">Guardar Usuario</button>
        <a href="crud_usuarios.php">Cancelar</a>
    </form>
</body>
</html>