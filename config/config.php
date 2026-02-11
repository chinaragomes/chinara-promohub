<?php
/**
 * Application Configuration
 * Chinara PromoHub
 */

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Upload Settings
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('UPLOAD_MAX_SIZE', env('UPLOAD_MAX_SIZE', 5242880)); // 5MB default
define('UPLOAD_ALLOWED_TYPES', explode(',', env('UPLOAD_ALLOWED_TYPES', 'jpg,jpeg,png,gif,webp')));

// Application Settings
define('APP_NAME', 'Chinara PromoHub');
define('APP_VERSION', '1.0.0');

// Security Settings
define('SESSION_LIFETIME', 7200); // 2 hours
define('CSRF_TOKEN_LIFETIME', 3600); // 1 hour

// Ensure upload directory exists
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
