<?php
require_once '../../utils/SessionHelper.php';
require_once '../../utils/SecurityHelper.php';
require_once '../../config/Database.php';
require_once '../../models/Product.php';

SessionHelper::startSecureSession();

// Solo el admin entra aquí
if (!SessionHelper::isLoggedIn() || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../public/index.php?error=acceso_denegado");
    exit();
}

$database = new Database();
$db = $database->getConnection();
$productModel = new Product($db);
$productos = $productModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Stock | Admin</title>
    <link rel="stylesheet" href="../../public/assets/css/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #f4f4f4; }
        .img-preview { width: 60px; height: 60px; object-fit: contain; }
        .btn-add { background: #28a745; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Gestión de Inventario de Sneakers</h1>
    <a href="../../public/dashboard.php">← Volver al Panel</a> | 
    <a href="inventario.php" class="btn-add">+ Agregar Nuevo Producto</a>
    <hr>

    <?php if (isset($_GET['res']) && $_GET['res'] == 'eliminado'): ?>
        <p style="color: green;">✔ Producto eliminado correctamente.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Imagen</th>
                <th>Modelo</th>
                <th>Marca</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr>
                    <td>
                        <img src="../../public/assets/img/<?php echo $p['imagen']; ?>" class="img-preview" alt="sneaker">
                    </td>
                    <td><?php echo SecurityHelper::sanitize($p['nombre']); ?></td>
                    <td><?php echo SecurityHelper::sanitize($p['marca']); ?></td>
                    <td>$<?php echo number_format($p['precio'], 2); ?></td>
                    <td><?php echo $p['stock']; ?> pares</td>
                    <td>
                        <a href="editar_producto.php?id=<?php echo $p['id']; ?>" style="color: blue;">Editar</a> | 
                        <a href="../../controllers/ProductController.php?action=delete&id=<?php echo $p['id']; ?>" 
                           style="color: red;" 
                           onclick="return confirm('¿Estás seguro de eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>