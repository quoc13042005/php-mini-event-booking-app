<?php

// Tạm bật chế độ hiển thị lỗi (khi nộp bài có thể comment lại)
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

use App\Controllers\EventController;
use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Support\Response;

$config = require dirname(__DIR__) . '/config/app.php';
$events = require dirname(__DIR__) . '/src/Data/events.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// 1. Router: Giao diện Trang chủ
if ($path === '/' && $method === 'GET') {
    $controller = new HomeController();
    $data = $controller->index($config, $events);
    require dirname(__DIR__) . '/views/home.php';
    exit;
}

// 2. Router: Lấy danh sách sự kiện
if ($path === '/events') {
    if ($method === 'GET') {
        (new EventController())->index($events);
    } elseif ($method === 'HEAD') {
        (new EventController())->head();
    } else {
        Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'GET, HEAD']);
    }
} 
// 3. Router: Đăng ký đặt chỗ
elseif ($path === '/bookings') {
    if ($method === 'POST') {
        (new BookingController())->store($events);
    } else {
        Response::json(405, ['error' => 'Method Not Allowed'], ['Allow' => 'POST']);
    }
} 
// 4. Bắt lỗi đường dẫn không tồn tại
else {
    Response::json(404, ['error' => 'Endpoint Not Found. Vui lòng kiểm tra lại URL.']);
}