<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>MeroKirana Admin Dashboard</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="stylesheet" href="css/merokirana.css">
   <link rel="stylesheet" href="css/admin_modern.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="dashboard">

   <div class="admin-welcome">
      <h1 class="title"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
      <p>Welcome to MeroKirana Admin Panel - Manage your online grocery store</p>
   </div>

   <div class="box-container">

      <div class="box stats-card">
      <?php
         $total_pendings = 0;
         $select_pendings = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_pendings->execute(['pending']);
         while($fetch_pendings = $select_pendings->fetch(PDO::FETCH_ASSOC)){
            $total_pendings += $fetch_pendings['total_price'];
         };
      ?>
      <div class="stat-icon pending"><i class="fas fa-clock"></i></div>
      <h3>रु<?= $total_pendings; ?>/-</h3>
      <p>Pending Orders</p>
      <a href="admin_orders.php" class="btn">View Orders</a>
      </div>

      <div class="box stats-card">
      <?php
         $total_completed = 0;
         $select_completed = $conn->prepare("SELECT * FROM `orders` WHERE payment_status = ?");
         $select_completed->execute(['completed']);
         while($fetch_completed = $select_completed->fetch(PDO::FETCH_ASSOC)){
            $total_completed += $fetch_completed['total_price'];
         };
      ?>
      <div class="stat-icon completed"><i class="fas fa-check-circle"></i></div>
      <h3>रु<?= $total_completed; ?>/-</h3>
      <p>Completed Orders</p>
      <a href="admin_orders.php" class="btn">View Orders</a>
      </div>

      <div class="box stats-card">
      <?php
         $select_orders = $conn->prepare("SELECT * FROM `orders`");
         $select_orders->execute();
         $number_of_orders = $select_orders->rowCount();
      ?>
      <div class="stat-icon orders"><i class="fas fa-shopping-bag"></i></div>
      <h3><?= $number_of_orders; ?></h3>
      <p>Total Orders</p>
      <a href="admin_orders.php" class="btn">Manage Orders</a>
      </div>

      <div class="box stats-card">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`");
         $select_products->execute();
         $number_of_products = $select_products->rowCount();
      ?>
      <div class="stat-icon products"><i class="fas fa-box"></i></div>
      <h3><?= $number_of_products; ?></h3>
      <p>Products</p>
      <a href="admin_products.php" class="btn">Manage Products</a>
      </div>

      <div class="box stats-card">
      <?php
         $select_users = $conn->prepare("SELECT * FROM `users` WHERE user_type = ?");
         $select_users->execute(['user']);
         $number_of_users = $select_users->rowCount();
      ?>
      <div class="stat-icon users"><i class="fas fa-users"></i></div>
      <h3><?= $number_of_users; ?></h3>
      <p>Customers</p>
      <a href="admin_users.php" class="btn">View Customers</a>
      </div>

      <div class="box stats-card">
      <?php
         $select_shipped = $conn->prepare("SELECT * FROM `orders` WHERE delivery_status = ?");
         $select_shipped->execute(['shipped']);
         $number_of_shipped = $select_shipped->rowCount();
      ?>
      <div class="stat-icon shipped"><i class="fas fa-truck"></i></div>
      <h3><?= $number_of_shipped; ?></h3>
      <p>Shipped Orders</p>
      <a href="admin_orders.php" class="btn">Track Orders</a>
      </div>

   </div>

</section>

<section class="quick-actions-admin">
   <div class="action-card">
      <i class="fas fa-plus-circle"></i>
      <h3>Add Product</h3>
      <p>Add new products to your inventory</p>
      <a href="admin_products.php" class="btn">Add Product</a>
   </div>
   
   <div class="action-card">
      <i class="fas fa-chart-line"></i>
      <h3>Sales Report</h3>
      <p>View detailed sales analytics</p>
      <a href="admin_orders.php" class="btn">View Report</a>
   </div>
   
   <div class="action-card">
      <i class="fas fa-cog"></i>
      <h3>Settings</h3>
      <p>Manage store settings and preferences</p>
      <a href="admin_update_profile.php" class="btn">Settings</a>
   </div>
</section>













<script src="js/script.js"></script>

</body>
</html>