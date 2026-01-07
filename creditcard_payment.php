<?php
@include 'config.php';
@include 'creditcard_config.php';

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
   <title>Credit Card Payment</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
   .creditcard-payment {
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
   .creditcard-btn {
      background: #1e3c72;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      margin-top: 20px;
   }
   .creditcard-btn:hover {
      background: #162d5a;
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

<section class="creditcard-payment">
   <div class="payment-container">
      <h2>Complete Payment with Credit Card</h2>
      
      <div class="payment-details">
         <p><strong>Order ID:</strong> <?= $order_id; ?></p>
         <p><strong>Amount:</strong> रु<?= $amount; ?>/-</p>
      </div>
      
      <p>Click the button below to proceed with credit card payment:</p>
      
      <?= generateCreditCardForm($amount, $order_id); ?>
      
      <div style="margin-top: 20px;">
         <a href="checkout.php" class="option-btn">Back to Checkout</a>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>