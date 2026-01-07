<?php
// Mock eSewa Payment Gateway for Testing
session_start();

// Get form data
$amount = $_POST['amt'] ?? 0;
$order_id = $_POST['pid'] ?? '';
$success_url = $_POST['su'] ?? '';
$failure_url = $_POST['fu'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Mock eSewa Payment</title>
   <style>
   body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #60bb46 0%, #4a9c35 100%);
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
      max-width: 400px;
      width: 90%;
   }
   .esewa-logo {
      color: #60bb46;
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 20px;
   }
   .payment-details {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 8px;
      margin: 20px 0;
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
   <div class="esewa-logo">eSewa Mock Payment</div>
   
   <div class="payment-details">
      <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id); ?></p>
      <p><strong>Amount:</strong> रु<?= htmlspecialchars($amount); ?>/-</p>
   </div>
   
   <p>This is a mock eSewa payment gateway for testing purposes.</p>
   <p>Choose payment result:</p>
   
   <div>
      <a href="<?= $success_url; ?>?oid=<?= $order_id; ?>&amt=<?= $amount; ?>&refId=<?= uniqid('ESW'); ?>" 
         class="btn success-btn">Simulate Success</a>
      
      <a href="<?= $failure_url; ?>" 
         class="btn failure-btn">Simulate Failure</a>
   </div>
   
   <p style="margin-top: 20px; font-size: 12px; color: #666;">
      For production, replace with actual eSewa gateway URL
   </p>
</div>

</body>
</html>