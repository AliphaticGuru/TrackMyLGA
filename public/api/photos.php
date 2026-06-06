<?php
/**
 * API: Handle photo uploads and retrieval
 */

$db = Database::getInstance();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle photo upload
    
    // Verify CSRF token
    $csrf_token = $_POST['csrf_token'] ?? '';
    if (!AppSession::verify_csrf_token($csrf_token)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
        exit;
    }

    // Validate required fields
    $project_id = isset($_POST['project_id']) ? intval($_POST['project_id']) : null;
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';

    if (!$project_id || !isset($_FILES['photo'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing required fields']);
        exit;
    }

    // Verify project exists
    $project = $db->fetch("SELECT id FROM projects WHERE id = ?", [$project_id]);
    if (!$project) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Project not found']);
        exit;
    }

    // Process image
    $upload_result = ImageHandler::processUpload($_FILES['photo']);
    
    if (!$upload_result['success']) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => $upload_result['error']]);
        exit;
    }

    try {
        // Save photo metadata to database
        $db->execute("
            INSERT INTO project_photos 
            (project_id, file_path, thumbnail_path, file_size, session_id, description)
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $project_id,
            $upload_result['filename'],
            $upload_result['thumbnail'],
            $upload_result['size'],
            AppSession::getSessionId(),
            $description
        ]);

        http_response_code(201);
        echo json_encode([
            'success' => true,
            'message' => 'Photo uploaded successfully',
            'photo_id' => $db->lastInsertId(),
            'file' => $upload_result['filename'],
            'thumbnail' => $upload_result['thumbnail']
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to save photo']);
    }

} else {
    // Retrieve photos for a project
    $project_id = isset($_GET['project_id']) ? intval($_GET['project_id']) : null;

    try {
        if ($project_id) {
            $photos = $db->fetchAll("
                SELECT id, file_path, thumbnail_path, description, submission_date, verified
                FROM project_photos
                WHERE project_id = ?
                ORDER BY submission_date DESC
            ", [$project_id]);
        } else {
            $photos = $db->fetchAll("
                SELECT id, project_id, file_path, thumbnail_path, description, submission_date, verified
                FROM project_photos
                ORDER BY submission_date DESC
                LIMIT 100
            ");
        }

        http_response_code(200);
        echo json_encode([
            'success' => true,
            'data' => $photos,
            'total_photos' => count($photos)
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Error fetching photos']);
    }
}
