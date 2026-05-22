<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$cart = $data['cart'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);

foreach ($cart as $item) {
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, product_name, price, image, quantity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $item['id'], $item['name'], $item['price'], $item['image'], $item['quantity']]);
}

echo json_encode(['success' => true]);
?>