<?php
require_once '../../utils/SessionHelper.php';
require_once '../../utils/SecurityHelper.php';
SessionHelper::startSecureSession();

if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php"); exit();
}
$token = SecurityHelper::generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario | Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>
    <h2>Agregar Nuevo Sneaker</h2>
    <form action="../../controllers/ProductController.php?action=create" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
        
        <label>Modelo:</label><br>
        <input type="text" name="nombre" required placeholder="Ej: Air Jordan 1"><br><br>

        <label>Marca:</label><br>
        <input type="text" name="marca" required placeholder="Ej: Nike"><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" min="1" name="precio" required><br><br>

        <label>Stock:</label><br>
        <input type="number" min="0" name="stock" required><br><br>

        <label>Imagen del Tenis:</label><br>
        <input type="file" name="imagen" accept="image/*" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion"></textarea><br><br>

        <button type="submit" class="btn-login">Guardar Producto</button>
        <a href="../../public/dashboard.php">Volver</a>
    </form>
</body>
</html>