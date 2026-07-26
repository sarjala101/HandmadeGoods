<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];
$payment_method = $_POST['payment_method'] ?? 'cod';

// 1. Fetch Cart
$stmt = $conn->prepare("SELECT product_id, quantity, price FROM cart_items WHERE user_email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$res = $stmt->get_result();

$total = 0;
$items = [];
while ($row = $res->fetch_assoc()) {
    $total += $row['price'] * $row['quantity'];
    $items[] = $row;
}

if (empty($items)) { header("Location: cart.php"); exit(); }

// 2. Insert Order
$conn->begin_transaction();
try {
    $status = ($payment_method === 'khalti') ? 'Pending' : 'Confirmed';
    $stmt = $conn->prepare("INSERT INTO orders (user_email, total, status, payment_method) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $user_email, $total, $status, $payment_method);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($items as $item) {
        $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_item->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt_item->execute();
    }

    $conn->commit();

   if ($payment_method === 'khalti') {
    
    header("Location: khalti-payment-page.php?order_id=" . $order_id);
    } else {
    
    header("Location: order_confirmation.php?order_id=" . $order_id . "&status=Confirmed");
    }
    exit();
} catch (Exception $e) {
    $conn->rollback();
    die("Error: " . $e->getMessage());
}