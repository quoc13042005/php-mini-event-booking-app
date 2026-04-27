<?php


require __DIR__ . '/../vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

use App\Controllers\EventController;
use App\Controllers\BookingController;
use App\Support\Response;
use App\Controllers\HomeController;
$config = require dirname(__DIR__) . '/config/app.php';
$events = require dirname(__DIR__) . '/src/Data/events.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);


if ($path === '/' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $events);
    $viewPath = dirname(__DIR__) . '/views/home.php';
    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        echo "Lỗi: Không tìm thấy file tại " . $viewPath;
    }
    exit;
}

if ($path === '/events') {
    if ($method === 'GET') {
        (new EventController())->index($events);
    } elseif ($method === 'HEAD') {
        (new EventController())->head();
    } else {
        Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'GET, HEAD']);
    }
} 
elseif ($path === '/bookings') {
    if ($method === 'POST') {
        (new BookingController())->store($events);
    } else {
        Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'POST']);
    }
} 
else {
    Response::json(404, ['error' => 'Endpoint Not Found']);
}