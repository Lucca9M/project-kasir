<?php
session_start();
header('Content-Type: application/json');
include_once '../config/database.php';
include_once '../models/Transaksi.php';

$database = new Database();
$db = $database->getConnection();
$transaksi = new Transaksi($db);

// Ambil data JSON dari fetch()
$input = json_decode(file_get_contents('php://input'), true);

if (isset($input['action']) && $input['action'] == 'checkout') {
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['status' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $userId = $_SESSION['user_id'];
    $total = $input['total'];
    $items = $input['items'];

    $result = $transaksi->create($userId, $total, $items);
    echo json_encode($result);
}
?>
