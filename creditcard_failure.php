<?php
@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

$message[] = 'Credit card payment failed or was cancelled. Please try again.';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Credit Card Payment Failed</title>
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="payment-result">
   <div class="container">
      <h1 class="title">Credit Card Payment Failed</h1>
      
      <?php
      if(isset($message)){
         foreach($message as $msg){
            echo '<div class="message error"><span>'.$msg.'</span></div>';
         }
      }
      ?>
      
      <div class="actions">
         <a href="checkout.php" class="btn">Try Again</a>
         <a href="cart.php" class="option-btn">Back to Cart</a>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>