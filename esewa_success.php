<?php
@include 'config.php';
@include 'esewa_config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

$order_id = $_GET['orderId'] ?? '';
$user_id_param = $_GET['userId'] ?? '';

if($order_id && $user_id_param) {
    // Update order payment status
    $update_payment = $conn->prepare("UPDATE `orders` SET payment_status = 'completed' WHERE id = ?");
    $update_payment->execute([$order_id]);
    
    // Clear cart after successful payment
    $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
    $delete_cart->execute([$user_id]);
    
    $message = 'eSewa payment successful! Your order has been confirmed.';
} else {
    $message = 'Invalid payment response.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Payment Success</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="payment-result">
   <div class="container">
      <h1 class="title">Payment Status</h1>
      
      <?php
      if(isset($message)){
         echo '<div class="message"><span>'.$message.'</span></div>';
      }
      ?>
      
      <div class="payment-details">
         <p>Order ID: <span><?= htmlspecialchars($order_id); ?></span></p>
         <p>User ID: <span><?= htmlspecialchars($user_id_param); ?></span></p>
         <p>Status: <span>Payment Completed</span></p>
      </div>
      
      <div class="actions">
         <a href="orders.php" class="btn">View Orders</a>
         <a href="shop.php" class="option-btn">Continue Shopping</a>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>