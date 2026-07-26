<?php
include 'db.php';

// Updated query to join on user_email and include 'status'
$query = "
    SELECT o.id, u.username, o.total, o.created_at, o.status, o.payment_method
    FROM orders o
    JOIN app_users u ON o.user_email = u.email
    ORDER BY o.created_at DESC
";

$result = $conn->query($query);

if (!$result) {
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>View Orders | Admin</title>
  <style>
    /* Reset and Global Styles */
    * {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      display: flex;
      height: 100vh;
      background-color: rgb(241, 232, 222);
      color: #333;
      overflow: hidden; /* Prevents whole screen scroll */
    }

    /* FIXED SIDEBAR */
    .sidebar {
      width: 250px;
      background-color: rgb(111, 69, 3);
      padding: 30px 15px;
      display: flex;
      flex-direction: column;
      gap: 15px;
      flex-shrink: 0;
      height: 100vh;
      position: fixed; /* Keep sidebar from moving */
      left: 0;
      top: 0;
    }

    .sidebar h2 {
      color: white;
      text-align: center;
      margin-bottom: 30px;
      font-size: 1.5rem;
    }

    .sidebar a {
      text-decoration: none;
      color: white;
      background-color: rgb(123, 77, 3);
      padding: 12px;
      text-align: center;
      border-radius: 8px;
      font-weight: bold;
      transition: background 0.3s;
    }

    .sidebar a:hover {
      background-color: rgb(218, 145, 20);
    }

    /* Active link style */
    .sidebar a.active {
      background-color: rgb(218, 145, 20);
      color: #4b3202;
      font-weight: 900;
    }

    /* Logout Button pushed to bottom */
    .sidebar a.logout {
      margin-top: auto; 
      background-color: #d9534f;
    }

    /* MAIN CONTENT AREA */
    .main-content {
      margin-left: 250px; /* Space for the fixed sidebar */
      flex-grow: 1;
      padding: 40px;
      overflow-y: auto; /* Only table area scrolls */
      height: 100vh;
    }

    h2.page-title {
      color: #4b3202;
      margin-bottom: 25px;
      font-size: 24px;
    }

    /* TABLE STYLING */
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #7b4c00;
      color: white;
      text-transform: uppercase;
      font-size: 13px;
    }

    tr:hover {
      background-color: #fcf8f2;
    }

    /* STATUS BADGES */
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
        text-transform: capitalize;
    }
    .status-paid {
        background-color: #d4edda;
        color: #155724;
    }
    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    p.no-orders {
      font-style: italic;
      color: #888;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="manage_product.php">Manage Products</a>
    <a href="manage_orders.php" class="active">View Orders</a>
    <a href="manage_user.php">View Users</a>
    <a href="logout.php" class="logout">Logout</a>
  </div>

  <div class="main-content">
    <h2 class="page-title">Orders Management</h2>

    <?php if ($result->num_rows > 0): ?>
      <table>
        <thead>
          <tr>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Total Amount</th>
          <th>Method</th> <th>Status</th>
          <th>Order Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td>#<?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['username']) ?></td>
              <td><strong>Rs. <?= number_format($row['total'], 2) ?></strong></td>
            <td>
            <span class="method-badge">
            <?= htmlspecialchars($row['payment_method'] ?? 'Khalti') ?>
            </span>
            </td>
              <td>
                <?php 
                  $statusClass = (strtolower($row['status']) == 'paid') ? 'status-paid' : 'status-pending';
                ?>
                <span class="status-badge <?= $statusClass ?>">
                    <?= htmlspecialchars($row['status'] ?? 'Pending') ?>
                </span>
              </td>
              
              <td><?= date('M d, Y - h:i A', strtotime($row['created_at'])) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p class="no-orders">No orders have been placed yet.</p>
    <?php endif; ?>
  </div>

</body>
</html>