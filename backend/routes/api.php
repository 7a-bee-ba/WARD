<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/ProductService.php';
require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../services/StoreService.php';
require_once __DIR__ . '/../controllers/StoreController.php';

$db = Database::connect();
$productController = new ProductController(new ProductService($db));
$storeController = new StoreController(new StoreService($db));

// Support multipart/form-data product updates from a normal HTML form.
$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper((string) $_POST['_method']);
}

$uriPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
$scriptDirectory = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
$scriptDirectory = rtrim($scriptDirectory, '/');
if ($scriptDirectory !== '' && $scriptDirectory !== '.' && str_starts_with($uriPath, $scriptDirectory)) {
    $uriPath = substr($uriPath, strlen($scriptDirectory));
}
$path = '/' . trim($uriPath, '/');

// Dashboard
if ($method === 'GET' && $path === '/api/dashboard/stats') {
    $storeController->dashboard();

// Products and categories
} elseif ($method === 'GET' && $path === '/api/products/stats') {
    $productController->stats();
} elseif ($method === 'GET' && $path === '/api/categories') {
    $productController->categories();
} elseif ($method === 'GET' && $path === '/api/products') {
    $productController->index();
} elseif ($method === 'POST' && $path === '/api/products') {
    $productController->store();
} elseif (preg_match('#^/api/products/(\d+)$#', $path, $matches) === 1) {
    $productId = (int) $matches[1];
    if ($method === 'GET') {
        $productController->show($productId);
    } elseif ($method === 'PUT' || $method === 'PATCH') {
        $productController->update($productId);
    } elseif ($method === 'DELETE') {
        $productController->destroy($productId);
    } else {
        http_response_code(405);
        header('Allow: GET, PUT, PATCH, DELETE');
        echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    }

// Checkout and order management
} elseif ($method === 'POST' && $path === '/api/orders') {
    $storeController->createOrder();
} elseif ($method === 'GET' && $path === '/api/orders') {
    $storeController->orders();
} elseif (preg_match('#^/api/orders/(\d+)/status$#', $path, $matches) === 1 && ($method === 'PATCH' || $method === 'PUT')) {
    $storeController->updateOrderStatus((int) $matches[1]);
} elseif (preg_match('#^/api/orders/(\d+)$#', $path, $matches) === 1 && $method === 'GET') {
    $storeController->order((int) $matches[1]);

// Customer management
} elseif ($method === 'GET' && $path === '/api/customers') {
    $storeController->customers();

// Contact messages / admin inbox
} elseif ($method === 'POST' && $path === '/api/messages') {
    $storeController->createMessage();
} elseif ($method === 'GET' && $path === '/api/messages') {
    $storeController->messages();
} elseif (preg_match('#^/api/messages/(\d+)/read$#', $path, $matches) === 1 && ($method === 'PATCH' || $method === 'PUT')) {
    $storeController->setMessageRead((int) $matches[1]);
} elseif (preg_match('#^/api/messages/(\d+)$#', $path, $matches) === 1 && $method === 'DELETE') {
    $storeController->deleteMessage((int) $matches[1]);

} else {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => 'API route not found.']);
}
