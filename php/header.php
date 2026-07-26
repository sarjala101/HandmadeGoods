<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="header">
  <div class="container nav-container">

    <!-- Logo -->
    <div class="logo">
      <a href="../php/index.php">
        <img src="../img/logo2.png" class="logo" alt="Logo">
      </a>
    </div>

    <!-- Navigation -->
    <nav class="nav" id="nav-menu">
      <a class="active" href="../php/index.php">Home</a>
      <a href="../php/shop.php">Shop</a>
      <a href="../php/aboutus.php">About Us</a>
      <a href="../php/customorder.php">Custom Order</a>
      <a href="../php/contact.php">Contact</a>
    </nav>

    <!-- Icons -->
    <div class="icons">

      <input type="text" placeholder="Search..." class="search-box" />

      <span class="icon">
        <i class="fa-solid fa-magnifying-glass"></i>
      </span>

      <span class="icon">
        <a href="../php/cart.php" class="cart-link">
          <i class="fa-solid fa-cart-shopping" id="cart-icon"></i>
        </a>
      </span>

      <span class="icon">
        <?php
          if (isset($_SESSION['email'])) {
              $targetPage = 'profile.php';
              if (isset($_SESSION['role']) && strtolower(trim($_SESSION['role'])) === 'admin') {
                  $targetPage = 'dashboard.php';
              }
              echo '<a href="../php/' . $targetPage . '"><i class="fa-solid fa-user"></i></a>';
          } else {
              echo '<a href="../php/login.php"><i class="fa-solid fa-user"></i></a>';
          }
        ?>
      </span>

    </div>

  </div>
</header>
