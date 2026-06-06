<?php
/**
 * API: Get all LGAs with budget allocations
 */

$db = Database::getInstance();

try {
    $lgas = $db->fetchAll("
        SELECT 
            id, name, state, budget_allocation,
            (SELECT COUNT(*) FROM projects WHERE lga_id = lgas.id) as project_count,
            (SELECT COALESCE(SUM(allocated_budget), 0) FROM projects WHERE lga_id = lgas.id) as allocated_projects
        FROM lgas 
        ORDER BY state, name
    ");

    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $lgas,
        'total_lgas' => count($lgas)
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => APP_DEBUG ? $e->getMessage() : 'Error fetching LGAs'
    ]);
}
