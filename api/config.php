<?php
// =============================================
// KONFIGURASI DATABASE
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'papy1362_papwensmyid');
define('DB_PASS', 'VUqjwFArtB285XhNxRZc');
define('DB_NAME', 'papy1362_papwens.my.id');

// =============================================
// KONFIGURASI ADMIN
// =============================================
define('ADMIN_PASSWORD', '12345');       // Ganti dengan password admin Anda

// =============================================
// Koneksi Database
// =============================================
function getDB(): mysqli {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(200);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        echo json_encode([
            'error' => 'Database connection failed',
            'detail' => $conn->connect_error,
            'db_name' => DB_NAME,
            'db_user' => DB_USER,
        ]);
        exit;
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

// =============================================
// Helper: Send JSON Response
// =============================================
function sendJSON($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

// =============================================
// Helper: Get Request Body as Array
// =============================================
function getBody(): array {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? [];
}

// =============================================
// Handle OPTIONS (CORS Preflight)
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    http_response_code(204);
    exit;
}
