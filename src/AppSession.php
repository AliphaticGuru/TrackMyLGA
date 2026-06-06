<?php
/**
 * Session Handler
 * Manages secure, anonymous sessions for TrackMyLGA
 */

class AppSession {
    public static function start() {
        // Session configuration
        ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
        ini_set('session.save_path', SESSION_PATH);
        
        // Set cookie parameters
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'] ?? 'localhost',
            'secure' => COOKIE_SECURE,
            'httponly' => COOKIE_HTTPONLY,
            'samesite' => COOKIE_SAMESITE,
        ]);

        // Start session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Generate or retrieve anonymous session ID
        if (!isset($_SESSION['anonymous_id'])) {
            $_SESSION['anonymous_id'] = self::generateAnonymousId();
            $_SESSION['created_at'] = time();
        }

        // Check session expiration
        if (time() - $_SESSION['created_at'] > SESSION_LIFETIME) {
            self::destroy();
            self::start();
        }
    }

    public static function generateAnonymousId() {
        // Create a non-identifiable session ID
        return hash('sha256', uniqid() . time() . random_bytes(32));
    }

    public static function getSessionId() {
        return $_SESSION['anonymous_id'] ?? null;
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function destroy() {
        $_SESSION = [];
        if (session_status() !== PHP_SESSION_NONE) {
            session_destroy();
        }
    }

    public static function csrf_token() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = hash('sha256', random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verify_csrf_token($token) {
        return isset($_SESSION['csrf_token']) && 
               hash_equals($_SESSION['csrf_token'], $token);
    }
}
