<?php
declare(strict_types=1);

// Development CORS settings. Restrict Access-Control-Allow-Origin to your frontend
// domain before deploying this API publicly.
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept, X-Requested-With');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    require_once __DIR__ . '/../routes/api.php';
} catch (Throwable $exception) {
    error_log($exception->__toString());
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'Internal server error. Check the PHP error log for details.',
    ]);
}
