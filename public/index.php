<?php
require_once '../utils/SessionHelper.php';
require_once '../utils/SecurityHelper.php';

SessionHelper::startSecureSession();

if (SessionHelper::isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$csrf_token = SecurityHelper::generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneaker Store | Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <header>
            <h1>SNEAKER STORE</h1>
            <p>Accede para gestionar tu colección</p>
        </header>

        <div class="mensajes-sistema">
            <?php if (isset($_GET['error'])): ?>
                <div class="error-box" style="padding:10px; background:#ffebee; color:#c62828; border:1px solid #c62828; margin-bottom:15px; border-radius:4px; font-size:14px;">
                    <?php 
                        switch($_GET['error']) {
                            case 'incorrecto': echo "<strong>Error:</strong> Credenciales inválidas."; break;
                            case 'bloqueado': echo "<strong>Seguridad:</strong> Cuenta bloqueada por exceso de intentos."; break;
                            case 'no_existe': echo "<strong>Error:</strong> El usuario no está registrado."; break;
                            case 'csrf': echo "<strong>Seguridad:</strong> Token de sesión inválido."; break;
                            case 'acceso_denegado': echo "<strong>Aviso:</strong> No tienes permisos para entrar ahí."; break;
                            default: echo "Ocurrió un error inesperado.";
                        }
                    ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['res']) && $_GET['res'] == 'registro_exitoso'): ?>
                <div class="success-box" style="padding:10px; background:#e3f2fd; color:#1565c0; border:1px solid #1565c0; margin-bottom:15px; border-radius:4px; font-size:14px;">
                    <strong>¡Bienvenido!</strong> Tu cuenta ha sido creada. Ya puedes iniciar sesión.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'sesion_cerrada'): ?>
                <div class="success-box" style="padding:10px; background:#e8f5e9; color:#2e7d32; border:1px solid #2e7d32; margin-bottom:15px; border-radius:4px;">
                    Sesión cerrada correctamente.
                </div>
            <?php endif; ?>
        </div>

        <form id="loginForm" action="../controllers/AuthController.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="ejemplo@correo.com">
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required placeholder="********">
            </div>

            <button type="submit" class="btn-login">Ingresar</button>
            
            <div class="form-footer" style="text-align: center; margin-top: 15px;">
                <a href="auth/recuperar.php">¿Olvidaste tu contraseña?</a>
                <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
                <p>¿No tienes cuenta? <a href="registro.php" style="color: #2196F3; font-weight: bold; text-decoration: none;">Regístrate aquí</a></p>
            </div>
        </form>

        <div id="error-message" class="error-box" style="display:none; color:red; margin-top:10px;"></div>
    </div>

    <script src="assets/js/validation.js"></script>
</body>
</html>