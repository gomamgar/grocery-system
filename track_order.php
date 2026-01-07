<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
}

// Get order tracking info
if(isset($_GET['order_id'])){
   $order_id = $_GET['order_id'];
   $select_order = $conn->prepare("SELECT * FROM `orders` WHERE id = ? AND user_id = ?");
   $select_order->execute([$order_id, $user_id]);
   $order = $select_order->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Track Order - MeroKirana</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/merokirana.css">
   <style>
   .tracking-container {
      max-width: 80rem;
      margin: 2rem auto;
      padding: 2rem;
   }
   
   .tracking-header {
      background: linear-gradient(135deg, var(--orange), #ff6b35);
      color: var(--white);
      padding: 2rem;
      border-radius: 1rem;
      margin-bottom: 2rem;
   }
   
   .tracking-steps {
      display: flex;
      justify-content: space-between;
      margin: 3rem 0;
      position: relative;
   }
   
   .tracking-steps::before {
      content: '';
      position: absolute;
      top: 2rem;
      left: 0;
      right: 0;
      height: 2px;
      background: var(--light-bg);
      z-index: 1;
   }
   
   .step {
      text-align: center;
      position: relative;
      z-index: 2;
      flex: 1;
   }
   
   .step-icon {
      width: 4rem;
      height: 4rem;
      border-radius: 50%;
      background: var(--light-bg);
      color: var(--light-color);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      font-size: 1.8rem;
   }
   
   .step.active .step-icon {
      background: var(--orange);
      color: var(--white);
   }
   
   .step.completed .step-icon {
      background: var(--green);
      color: var(--white);
   }
   
   .order-details {
      background: var(--white);
      padding: 2rem;
      border-radius: 1rem;
      box-shadow: var(--box-shadow);
      margin-bottom: 2rem;
   }
   
   .delivery-info {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(25rem, 1fr));
      gap: 2rem;
      margin-top: 2rem;
   }
   
   .info-card {
      background: var(--light-bg);
      padding: 1.5rem;
      border-radius: 0.5rem;
   }
   </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="tracking-container">
   <?php if(isset($order)): ?>
   
   <div class="tracking-header">
      <h1><i class="fas fa-truck"></i> Track Your Order</h1>
      <p>Order ID: #<?= $order['id']; ?> | Placed on <?= date('M d, Y', strtotime($order['placed_on'])); ?></p>
   </div>

   <div class="tracking-steps">
      <div class="step <?= in_array($order['delivery_status'], ['confirmed', 'preparing', 'shipped', 'delivered']) ? 'completed' : 'active'; ?>">
         <div class="step-icon"><i class="fas fa-check-circle"></i></div>
         <h3>Order Confirmed</h3>
         <p>Your order has been confirmed</p>
      </div>
      
      <div class="step <?= in_array($order['delivery_status'], ['preparing', 'shipped', 'delivered']) ? 'completed' : ($order['delivery_status'] == 'confirmed' ? 'active' : ''); ?>">
         <div class="step-icon"><i class="fas fa-box"></i></div>
         <h3>Preparing</h3>
         <p>We're preparing your items</p>
      </div>
      
      <div class="step <?= in_array($order['delivery_status'], ['shipped', 'delivered']) ? 'completed' : ($order['delivery_status'] == 'preparing' ? 'active' : ''); ?>">
         <div class="step-icon"><i class="fas fa-shipping-fast"></i></div>
         <h3>Shipped</h3>
         <p>Your order is on the way</p>
      </div>
      
      <div class="step <?= $order['delivery_status'] == 'delivered' ? 'completed' : ($order['delivery_status'] == 'shipped' ? 'active' : ''); ?>">
         <div class="step-icon"><i class="fas fa-home"></i></div>
         <h3>Delivered</h3>
         <p>Order delivered successfully</p>
      </div>
   </div>

   <div class="order-details">
      <h2>Order Details</h2>
      <div class="delivery-info">
         <div class="info-card">
            <h3><i class="fas fa-map-marker-alt"></i> Delivery Address</h3>
            <p><?= $order['address']; ?></p>
         </div>
         
         <div class="info-card">
            <h3><i class="fas fa-credit-card"></i> Payment Method</h3>
            <p><?= ucfirst($order['method']); ?></p>
         </div>
         
         <div class="info-card">
            <h3><i class="fas fa-rupee-sign"></i> Total Amount</h3>
            <p>रु <?= $order['total_price']; ?>/-</p>
         </div>
         
         <div class="info-card">
            <h3><i class="fas fa-phone"></i> Contact</h3>
            <p><?= $order['number']; ?></p>
         </div>
      </div>
   </div>

   <?php else: ?>
   <div class="order-details">
      <h2>Order Not Found</h2>
      <p>Please check your order ID and try again.</p>
      <a href="orders.php" class="btn">View All Orders</a>
   </div>
   <?php endif; ?>

</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>