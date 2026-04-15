<?php
// =============================================
// KONFIGURASI DATABASE
// Sesuaikan dengan kredensial hosting Rumahweb
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_user');       // Ganti dengan username database
define('DB_PASS', 'your_db_password');   // Ganti dengan password database
define('DB_NAME', 'your_db_name');       // Ganti dengan nama database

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
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]);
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
