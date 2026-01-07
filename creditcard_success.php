<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

$order_id = $_GET['oid'] ?? '';
$amount = $_GET['amount'] ?? '';
$txn_id = $_GET['txn_id'] ?? '';

if($order_id && $amount && $txn_id) {
    // Mock verification for testing
    if($txn_id && strpos($txn_id, 'CC') === 0) {
        // Payment verified successfully (mock)
        $update_payment = $conn->prepare("UPDATE `orders` SET payment_status = 'completed', cc_txn_id = ? WHERE id = ?");
        $update_payment->execute([$txn_id, $order_id]);
        
        // Clear cart after successful payment
        $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE user_id = ?");
        $delete_cart->execute([$user_id]);
        
        $message[] = 'Credit card payment successful! Your order has been confirmed.';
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
   <title>Credit Card Payment Success</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="payment-result">
   <div class="container">
      <h1 class="title">Credit Card Payment Status</h1>
      
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message"><span>'.$msg.'</span></div>';
         }
      }
      ?>
      
      <div class="payment-details">
         <p>Order ID: <span><?= htmlspecialchars($order_id); ?></span></p>
         <p>Amount: <span>रु<?= htmlspecialchars($amount); ?>/-</span></p>
         <p>Transaction ID: <span><?= htmlspecialchars($txn_id); ?></span></p>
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