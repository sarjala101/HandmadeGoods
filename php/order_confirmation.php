<?php
session_start();
include 'db.php';


$status_from_url = isset($_GET['status']) ? $_GET['status'] : '';
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;


$is_success = ($status_from_url === 'Completed' || $status_from_url === 'Confirmed');


if ($is_success && isset($_SESSION['email'])) {
    $user_email = $_SESSION['email'];
    $clear_cart = $conn->prepare("DELETE FROM cart_items WHERE user_email = ?");
    $clear_cart->bind_param("s", $user_email);
    $clear_cart->execute();
    $clear_cart->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed | Handcrafted Goods</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background-color: #f5f1e9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .message-card { 
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 8px 20px rgba(123, 76, 0, 0.15); 
            text-align: center; 
            max-width: 450px; 
            width: 90%; 
        }
        .icon { font-size: 60px; margin-bottom: 15px; }
        .success-color { color: #28a745; }
        h1 { color: #7b4c00; font-size: 2.2rem; margin-bottom: 15px; }
        p { font-size: 1.15rem; color: #4b3202; line-height: 1.6; margin: 10px 0; }
        .btn-home { 
            display: inline-block; 
            margin-top: 25px; 
            padding: 12px 35px; 
            background-color: #7b4c00; 
            color: white; 
            text-decoration: none; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 1.1rem;
            transition: 0.3s; 
        }
        .btn-home:hover { background-color: #a86f15; }
    </style>
</head>
<body>

<div class="message-card">
    <div class="icon success-color">✔</div>
    
    <?php if ($status_from_url === 'Completed'): ?>
        <h1>Payment Successful!</h1>
        <p>Thank you! Your Khalti payment was processed successfully.</p>
    <?php else: ?>
        <h1>Order Confirmed!</h1>
        <p>Thank you for your order! We have received your request and will prepare it for delivery shortly.</p>
    <?php endif; ?>

    <a href="index.php" class="btn-home">Return to Home</a>
</div>

</body>
</html>