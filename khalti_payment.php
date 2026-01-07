<?php
@include 'config.php';
@include 'khalti_config.php';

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
   <title>Khalti Payment</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
   .khalti-payment {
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
   .khalti-btn {
      background: #5C2D91;
      color: white;
      padding: 15px 30px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
      margin-top: 20px;
   }
   .khalti-btn:hover {
      background: #4A1F7A;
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

<section class="khalti-payment">
   <div class="payment-container">
      <h2>Complete Payment with Khalti</h2>
      
      <div class="payment-details">
         <p><strong>Order ID:</strong> <?= $order_id; ?></p>
         <p><strong>Amount:</strong> रु<?= $amount; ?>/-</p>
      </div>
      
      <p>Click the button below to proceed with Khalti payment:</p>
      
      <!-- For testing, redirect to mock -->
      <form action="khalti_mock.php" method="GET">
         <input type="hidden" name="oid" value="<?= $order_id; ?>">
         <input type="hidden" name="amount" value="<?= $amount * 100; ?>">
         <input type="submit" value="Pay with Khalti" class="khalti-btn">
      </form>
      
      <!-- For production, use this instead:
      <?= generateKhaltiButton($amount, $order_id, 'E-commerce Order'); ?>
      -->
      
      <div style="margin-top: 20px;">
         <a href="checkout.php" class="option-btn">Back to Checkout</a>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>