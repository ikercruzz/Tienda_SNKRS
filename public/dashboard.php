<?php
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';
SessionHelper::startSecureSession();

if (!SessionHelper::isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$nombre = SecurityHelper::sanitize($_SESSION['nombre']);
$rol = $_SESSION['rol'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Sneaker Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Bienvenido, <?php echo $nombre; ?></h1>
    <p>Tu rol es: <strong><?php echo strtoupper($rol); ?></strong></p>

    <nav>
        <ul>
            <li><a href="dashboard.php">Inicio</a></li>
            
            <li><a href="../public/catalogo.php">Ver Catálogo de Sneakers</a></li>

            <?php if ($rol === 'admin'): ?>
                <li style="background: #eee; padding: 10px; margin-top: 10px;">
                    <strong>ZONA DE ADMINISTRACIÓN</strong>
                    <ul>
                        <li><a href="../views/admin/crud_usuarios.php">Gestión de Usuarios (CRUD)</a></li>
                        <li><a href="../views/admin/crud_stock.php">Gestión de Inventario (Stock)</a></li>                    
                    </ul>
                </li>
            <?php endif; ?>

            <li><a href="../controllers/LogoutController.php" style="color:red;">Cerrar Sesión</a></li>
        </ul>
    </nav>
</body>
</html>