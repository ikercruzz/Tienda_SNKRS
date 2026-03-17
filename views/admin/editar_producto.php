<?php
require_once '../../config/Database.php';
require_once '../../models/Product.php';
require_once '../../utils/SessionHelper.php';
require_once '../../utils/SecurityHelper.php';

SessionHelper::startSecureSession();

if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php");
    exit();
}

$db = (new Database())->getConnection();
$productModel = new Product($db);

// Obtener los datos actuales del producto
$id = $_GET['id'] ?? null;
$producto = $productModel->getById($id);

if (!$producto) {
    die("Producto no encontrado.");
}

$token = SecurityHelper::generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Sneaker | Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
</head>
<body>
    <h2>Editar Información del Producto</h2>
    <form action="../../controllers/ProductController.php?action=update" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
        
        <label>Modelo:</label><br>
        <input type="text" name="nombre" value="<?php echo SecurityHelper::sanitize($producto['nombre']); ?>" required><br><br>

        <label>Marca:</label><br>
        <input type="text" name="marca" value="<?php echo SecurityHelper::sanitize($producto['marca']); ?>" required><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" min="0.01" name="precio" value="<?php echo $producto['precio']; ?>" required><br><br>

        <label>Stock:</label><br>
        <input type="number" min="0" name="stock" value="<?php echo $producto['stock']; ?>" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion"><?php echo SecurityHelper::sanitize($producto['descripcion']); ?></textarea><br><br>

        <button type="submit" class="btn-login">Actualizar Producto</button>
        <a href="crud_stock.php">Cancelar</a>
    </form>
</body>
</html>