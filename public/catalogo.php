<?php
require_once '../config/Database.php';
require_once '../models/Product.php';
require_once '../utils/SessionHelper.php';

// Iniciamos sesión segura
SessionHelper::startSecureSession();

// SEGURIDAD: Si el usuario no está logueado, lo mandamos al login
if (!SessionHelper::isLoggedIn()) {
    header("Location: index.php?error=no_sesion");
    exit();
}

// Conexión y obtención de datos
$database = new Database();
$db = $database->getConnection();
$productModel = new Product($db);
$sneakers = $productModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo | Sneaker Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Un poco de estilo rápido para que no se vea desordenado */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 25px;
            padding: 20px;
        }
        .card {
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: 0.3s;
            background: #fff;
        }
        .card:hover { transform: translateY(-5px); }
        .card img { max-width: 100%; height: 160px; object-fit: contain; }
        .btn-buy {
            background: #000;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
    </style>
</head>
<body>
    <header style="padding: 20px; background: #f8f9fa; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>SNEAKER STORE</h1>
            <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></p>
        </div>
        <nav>
            <a href="dashboard.php" style="text-decoration: none; color: #333; margin-right: 15px;">Inicio</a>
            <a href="../controllers/LogoutController.php" style="color: red;">Cerrar Sesión</a>
        </nav>
    </header>

    <div class="product-grid">
        <?php if (empty($sneakers)): ?>
            <p>No hay sneakers disponibles en este momento. Vuelve pronto.</p>
        <?php else: ?>
            <?php foreach ($sneakers as $s): ?>
                <div class="card">
                    <img src="assets/img/<?php echo $s['imagen']; ?>" alt="<?php echo $s['nombre']; ?>">
                    <h3 style="margin: 10px 0 5px;"><?php echo $s['nombre']; ?></h3>
                    <p style="color: #666; font-size: 14px;"><?php echo $s['marca']; ?></p>
                    <p style="font-weight: bold; font-size: 18px; color: #2196F3; margin: 10px 0;">
                        $<?php echo number_format($s['precio'], 2); ?>
                    </p>
                    <button class="btn-buy">Añadir al carrito</button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>