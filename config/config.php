<?php
/**
 * Database Configuration
 * Supports both SQLite (development) and MySQL (production)
 */

// Check if running in Docker
$is_docker = file_exists('/.dockerenv');

// Database Configuration
define('DB_TYPE', getenv('DB_TYPE') ?: ($is_docker ? 'mysql' : 'sqlite'));

if (DB_TYPE === 'mysql') {
    define('DB_HOST', getenv('DB_HOST') ?: 'db');
    define('DB_NAME', getenv('DB_NAME') ?: 'trackmylga');
    define('DB_USER', getenv('DB_USER') ?: 'trackuser');
    define('DB_PASS', getenv('DB_PASS') ?: 'trackuser');
    define('DB_PORT', getenv('DB_PORT') ?: 3306);
} else {
    // SQLite configuration for local development
    define('DB_PATH', __DIR__ . '/../database/trackmylga.sqlite');
}

// Session Configuration
define('SESSION_LIFETIME', 86400 * 7); // 7 days
define('SESSION_PATH', __DIR__ . '/../sessions');
define('COOKIE_SECURE', false); // Set to true in production with HTTPS
define('COOKIE_HTTPONLY', true);
define('COOKIE_SAMESITE', 'Lax');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_TEMP_DIR', __DIR__ . '/../uploads/temp');
define('THUMBNAIL_DIR', __DIR__ . '/../uploads/thumbnails');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);
define('ALLOWED_MIME_TYPES', ['image/jpeg', 'image/png', 'image/gif']);

// Image Processing
define('THUMBNAIL_WIDTH', 200);
define('THUMBNAIL_HEIGHT', 200);
define('MAX_IMAGE_WIDTH', 1920);
define('MAX_IMAGE_HEIGHT', 1080);
define('IMAGE_QUALITY', 85);

// Application Settings
define('APP_NAME', 'TrackMyLGA');
define('APP_DESCRIPTION', 'Local Governance Transparency Portal');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');

// Ensure upload directories exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!is_dir(UPLOAD_TEMP_DIR)) {
    mkdir(UPLOAD_TEMP_DIR, 0755, true);
}
if (!is_dir(THUMBNAIL_DIR)) {
    mkdir(THUMBNAIL_DIR, 0755, true);
}
if (!is_dir(SESSION_PATH)) {
    mkdir(SESSION_PATH, 0755, true);
}
