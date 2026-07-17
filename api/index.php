<?php
// api/index.php - API untuk mengambil data siswa

// Error reporting untuk debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Headers
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Mendapatkan direktori
$current_dir = dirname(__FILE__);
$root_dir = dirname($current_dir);

// Require files
require_once $root_dir . '/conf/database.php';
require_once $root_dir . '/conf/models/SiswaModel.php';
require_once $root_dir . '/conf/controllers/SiswaController.php';

// Koneksi DB
try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        throw new Exception("Koneksi database gagal");
    }
    
    $model = new SiswaModel($db);
    $controller = new SiswaController($model);
    
} catch (Exception $e) {
    echo json_encode(array("error" => $e->getMessage()));
    exit();
}

// Routing
$method = $_SERVER['REQUEST_METHOD'];
$path_info = $_SERVER['PATH_INFO'] ?? '';
$request = explode('/', trim($path_info == '' ? '/' : $path_info, '/'));

// Cek endpoint
if (isset($request[0]) && $request[0] == 'siswa') {
    
    switch ($method) {
        case 'GET':
            if (isset($request[1]) && is_numeric($request[1])) {
                $controller->getById($request[1]);
            } else {
                $controller->getAll();
            }
            break;
        default:
            http_response_code(405);
            echo json_encode(array("message" => "Method tidak diizinkan"));
            break;
    }
    
} else {
    http_response_code(200);
    echo json_encode(array(
        "message" => "API Server Running",
        "endpoints" => array(
            "GET /siswa" => "Mendapatkan semua data siswa",
            "GET /siswa/{id}" => "Mendapatkan data siswa berdasarkan ID"
        ),
        "status" => "online"
    ));
}
?>