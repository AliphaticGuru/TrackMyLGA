<?php
/**
 * API: Database initialization check
 */

$db = Database::getInstance();

// Try to initialize database if needed
$initialized = $db->initializeDatabase();

if ($initialized) {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Database initialized']);
} else {
    http_response_code(200);
    echo json_encode(['success' => true, 'message' => 'Database already initialized']);
}
