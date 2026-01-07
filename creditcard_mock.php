<?php
// Mock Credit Card Payment Gateway for Testing
session_start();

$amount = $_POST['amount'] ?? 0;
$order_id = $_POST['order_id'] ?? '';
$success_url = $_POST['success_url'] ?? '';
$failure_url = $_POST['failure_url'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Mock Credit Card Payment</title>
   <style>
   body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
      margin: 0;
      padding: 20px;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
   }
   .payment-container {
      background: white;
      padding: 2rem;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
      text-align: center;
      max-width: 450px;
      width: 90%;
   }
   .cc-logo {
      color: #1e3c72;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
   }
   .payment-form {
      text-align: left;
      margin: 20px 0;
   }
   .form-group {
      margin-bottom: 15px;
   }
   .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
   }
   .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 5px;
      box-sizing: border-box;
   }
   .btn {
      padding: 12px 25px;
      margin: 10px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      text-decoration: none;
      display: inline-block;
   }
   .success-btn {
      background: #28a745;
      color: white;
   }
   .failure-btn {
      background: #dc3545;
      color: white;
   }
   .btn:hover {
      opacity: 0.9;
   }
   </style>
</head>
<body>

<div class="payment-container">
   <div class="cc-logo">Credit Card Payment</div>
   
   <div class="payment-form">
      <div class="form-group">
         <label>Card Number:</label>
         <input type="text" placeholder="1234 5678 9012 3456" maxlength="19" readonly>
      </div>
      <div class="form-group">
         <label>Expiry Date:</label>
         <input type="text" placeholder="MM/YY" maxlength="5" readonly>
      </div>
      <div class="form-group">
         <label>CVV:</label>
         <input type="text" placeholder="123" maxlength="3" readonly>
      </div>
      <div class="form-group">
         <label>Amount:</label>
         <input type="text" value="रु<?= htmlspecialchars($amount); ?>/-" readonly>
      </div>
   </div>
   
   <p>This is a mock credit card payment for testing.</p>
   <p>Choose payment result:</p>
   
   <div>
      <a href="<?= $success_url; ?>?oid=<?= $order_id; ?>&amount=<?= $amount; ?>&txn_id=<?= uniqid('CC'); ?>" 
         class="btn success-btn">Simulate Success</a>
      
      <a href="<?= $failure_url; ?>" 
         class="btn failure-btn">Simulate Failure</a>
   </div>
   
   <p style="margin-top: 20px; font-size: 12px; color: #666;">
      For production, integrate with actual payment processor
   </p>
</div>

</body>
</html>