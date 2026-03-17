<?php
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';

SessionHelper::startSecureSession();
$token = SecurityHelper::generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneaker Store | Registro</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <header>
            <h1>CREAR CUENTA</h1>
            <p>Únete a la comunidad sneakerhead</p>
        </header>

        <form action="../controllers/RegisterController.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
            
            <div class="form-group">
                <label for="nombre">Nombre Completo:</label>
                <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre">
            </div>

            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required placeholder="ejemplo@correo.com">
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="Mínimo 8 caracteres">
            </div>

            <button type="submit" class="btn-login">Registrarme</button>
            
            <div class="form-footer" style="margin-top: 15px; text-align: center;">
                <p>¿Ya tienes cuenta? <a href="index.php">Inicia sesión aquí</a></p>
            </div>
        </form>
    </div>
</body>
</html>