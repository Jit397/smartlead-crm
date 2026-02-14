<?php

require_once __DIR__ . '/../middleware/CorsMiddleware.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/LeadController.php';

CorsMiddleware::handle();

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/smartlead-crm/backend/public/api', '', $path);

// Auth routes
if($path === '/auth/register' && $method === 'POST') {
    $controller = new AuthController();
    $controller->register();
    exit();
}

if($path === '/auth/login' && $method === 'POST') {
    $controller = new AuthController();
    $controller->login();
    exit();
}

if($path === '/auth/me' && $method === 'GET') {
    $controller = new AuthController();
    $controller->getCurrentUser();
    exit();
}

// Lead routes
if(preg_match('/^\/leads$/', $path)) {
    $controller = new LeadController();
    
    if($method === 'GET') {
        $controller->getAll();
    } elseif($method === 'POST') {
        $controller->create();
    }
    exit();
}

if(preg_match('/^\/leads\/(\d+)$/', $path, $matches)) {
    $controller = new LeadController();
    $id = $matches[1];
    
    if($method === 'GET') {
        $controller->getById($id);
    } elseif($method === 'PUT') {
        $controller->update($id);
    } elseif($method === 'DELETE') {
        $controller->delete($id);
    }
    exit();
}

if($path === '/leads/analytics' && $method === 'GET') {
    $controller = new LeadController();
    $controller->getAnalytics();
    exit();
}

// 404
http_response_code(404);
echo json_encode(['message' => 'Route not found']);
