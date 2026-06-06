<?php
/**
 * API: Get projects by LGA
 */

$db = Database::getInstance();

try {
    // Get LGA ID from query parameter
    $lga_id = isset($_GET['lga_id']) ? intval($_GET['lga_id']) : null;

    if ($lga_id) {
        $projects = $db->fetchAll("
            SELECT 
                p.id, p.title, p.category, p.allocated_budget, 
                p.status, p.description, p.start_date, p.expected_completion,
                (SELECT COUNT(*) FROM project_photos WHERE project_id = p.id) as photo_count
            FROM projects p
            WHERE p.lga_id = ?
            ORDER BY p.status DESC, p.created_at DESC
        ", [$lga_id]);
    } else {
        $projects = $db->fetchAll("
            SELECT 
                p.id, p.title, p.category, p.allocated_budget, 
                p.status, p.description, p.start_date, p.expected_completion,
                l.name as lga_name,
                (SELECT COUNT(*) FROM project_photos WHERE project_id = p.id) as photo_count
            FROM projects p
            JOIN lgas l ON p.lga_id = l.id
            ORDER BY p.status DESC, p.created_at DESC
            LIMIT 50
        ");
    }

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $projects,
        'total_projects' => count($projects)
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => APP_DEBUG ? $e->getMessage() : 'Error fetching projects'
    ]);
}
