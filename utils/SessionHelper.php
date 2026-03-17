<?php
class SessionHelper {
    // Configura e inicia la sesión con parámetros de seguridad
    public static function startSecureSession() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true, // Evita acceso por JavaScript (Prevención XSS)
                'cookie_secure' => false,  // Cambiar a true si usas HTTPS (SSL)
                'cookie_samesite' => 'Lax', // Protege contra CSRF
            ]);
        }
    }

    // Proceso de Login: REGLA OBLIGATORIA DEL PROYECTO
    public static function login($user_id, $user_name, $user_role) {
        // Regenerar ID de sesión para evitar Session Fixation [cite: 27]
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['nombre'] = $user_name;
        $_SESSION['rol'] = $user_role;
        $_SESSION['ultimo_acceso'] = time();
    }

    // Verifica si el usuario está autenticado [cite: 31]
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Destruye la sesión completamente [cite: 36]
    public static function logout() {
        session_unset();
        session_destroy();
    }
}