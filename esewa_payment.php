<?php
@include 'config.php';
@include 'esewa_config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

if(!isset($_SESSION['order_id']) || !isset($_SESSION['payment_amount'])) {
   header('location:checkout.php');
   exit;
}

$order_id = $_SESSION['order_id'];
$amount = $_SESSION['payment_amount'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>eSewa Payment</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
   .esewa-payment {
      min-height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
   }
   .payment-container {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 400px;
   }
   .esewa-btn {
      background: #60bb46;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      margin-top: 20px;
   }
   .esewa-btn:hover {
      background: #4a9c35;
   }
   .payment-details {
      margin: 20px 0;
      padding: 15px;
      background: #f8f9fa;
      border-radius: 5px;
   }
   </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="esewa-payment">
   <div class="payment-container">
      <h2>Complete Payment with eSewa</h2>
      
      <div class="payment-details">
         <p><strong>Order ID:</strong> <?= $order_id; ?></p>
         <p><strong>Amount:</strong> रु<?= $amount; ?>/-</p>
      </div>
      
      <p>Click the button below to proceed with eSewa payment:</p>
      
      <?= generateEsewaForm($amount, $order_id, $user_id); ?>
      
      <div style="margin-top: 20px;">
         <a href="checkout.php" class="option-btn">Back to Checkout</a>
      </div>
   </div>
</section>

<script>
// Auto-submit form after 3 seconds (optional)
setTimeout(function() {
   if(confirm('Proceed to eSewa payment?')) {
      document.getElementById('esewaForm').submit();
   }
}, 3000);
</script>

<?php include 'footer.php'; ?>

</body>
</html>