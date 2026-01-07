<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

$token = $_GET['token'] ?? '';
$amount = $_GET['amount'] ?? '';
$order_id = $_GET['oid'] ?? '';
$amount_rupees = $amount / 100; // Convert paisa to rupees

if($token && $amount && $order_id) {
    // Mock verification for testing (replace with actual Khalti verification in production)
    if($token && strpos($token, 'KHL') === 0) {
        // Payment verified successfully (mock)
        $update_payment = $conn->prepare("UPDATE `orders` SET payment_status = 'completed', khalti_token = ? WHERE id = ?");
        $update_payment->execute([$token, $order_id]);
        
        // Clear cart after successful payment
        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $delete_cart->execute([$user_id]);
        
        $message[] = 'Khalti payment successful! Your order has been confirmed.';
    } else {
        $message[] = 'Payment verification failed. Please contact support.';
    }
} else {
    $message[] = 'Invalid payment response.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Khalti Payment Success</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="payment-result">
   <div class="container">
      <h1 class="title">Khalti Payment Status</h1>
      
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message"><span>'.$msg.'</span></div>';
         }
      }
      ?>
      
      <div class="payment-details">
         <p>Order ID: <span><?= htmlspecialchars($order_id); ?></span></p>
         <p>Amount: <span>रु<?= htmlspecialchars($amount_rupees); ?>/-</span></p>
         <p>Token: <span><?= htmlspecialchars($token); ?></span></p>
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