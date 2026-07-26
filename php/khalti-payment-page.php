<?php
session_start();
require_once __DIR__ . '/db.php';

// 1. Validate order
$order_id = $_GET['order_id'] ?? null;
if (!$order_id) {
    die("Invalid order.");
}

// 2. Fetch order details
$stmt = $conn->prepare("SELECT total, status FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found.");
}

if ($order['status'] !== 'Pending') {
    die("This order cannot be paid.");
}

$total_amount = $order['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Finalize Payment | Handcrafted Goods</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        body {
            background: #f5f5f5;
        }
        .payment-card {
            max-width: 420px;
            margin: 100px auto;
            padding: 35px;
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
        }
        .khalti-logo {
            width: 150px;
            margin-bottom: 20px;
        }
        .amount-display {
            font-size: 26px;
            font-weight: bold;
            color: #5c2d91;
            margin: 20px 0;
        }
        .pay-btn {
            background: #5c2d91;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
        }
        .pay-btn:hover {
            background: #4a2375;
        }
        .cancel-link {
            margin-top: 18px;
            display: inline-block;
            font-size: 14px;
            color: #777;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="payment-card">
    <img src="../img/khalti-logo.png" alt="Khalti Logo" class="khalti-logo">
    <h2>Payment Confirmation</h2>

    <p>
    You are paying for your order for <strong>Handcrafted Goods</strong>
    </p>


    <div class="amount-display">
        Rs. <?= number_format($total_amount, 2) ?>
    </div>

    <!-- IMPORTANT: Redirects to backend initiate API -->
    <a href="../api/khalti-payment.php?order_id=<?= $order_id ?>"
       class="pay-btn"
       style="display:inline-block; text-decoration:none; line-height:22px;">
        Pay with Khalti
    </a>

    <a href="checkout.php" class="cancel-link">
        Cancel and go back
    </a>
</div>

</body>
</html>
