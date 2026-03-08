<?php
 
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/app.php';

require_once __DIR__ . '/app/Controllers/RoomController.php';
require_once __DIR__ . '/app/Services/RoomService.php';
require_once __DIR__ . '/app/Repositories/RoomRepository.php';

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (strpos($requestPath, BASE_URL) === 0) {
    $requestPath = substr($requestPath, strlen(BASE_URL));
}

/*
|------------
| Home Route
|------------
*/
if ($requestPath === '' || $requestPath === '/') {
    require __DIR__ . '/pages/home/index.php';
    exit;
}

/*
|------------
| Room Route
|------------
*/
if (preg_match('#^/room/([A-Za-z0-9]{6})$#', $requestPath, $matches)) {
    $controller = new RoomController();
    $controller->show(strtoupper($matches[1]));
    exit;
}

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$uri = str_replace('online-karaoke/', '', $uri);

if (preg_match('#^room/([A-Za-z0-9]{6})$#', $uri, $matches)) {
    require_once BASE_PATH . '/app/Controllers/RoomController.php';
    require_once BASE_PATH . '/app/Services/RoomService.php';
    require_once BASE_PATH . '/app/Repositories/RoomRepository.php';

    (new RoomController())->show($matches[1]);
    exit;
}

/*
|----------
| Fallback
|----------
*/
http_response_code(404);
echo "404 - Page Not Found";
exit;