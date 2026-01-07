<?php
// Mock Khalti Payment Gateway for Testing
session_start();

$order_id = $_GET['oid'] ?? '';
$amount = $_GET['amount'] ?? 0;
$amount_rupees = $amount / 100; // Convert paisa to rupees
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Mock Khalti Payment</title>
   <style>
   body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #5C2D91 0%, #8E44AD 100%);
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
   .khalti-logo {
      color: #5C2D91;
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
   <div class="khalti-logo">Khalti Mock Payment</div>
   
   <div class="payment-details">
      <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id); ?></p>
      <p><strong>Amount:</strong> रु<?= htmlspecialchars($amount_rupees); ?>/-</p>
   </div>
   
   <p>This is a mock Khalti payment gateway for testing purposes.</p>
   <p>Choose payment result:</p>
   
   <div>
      <a href="khalti_success.php?token=<?= uniqid('KHL'); ?>&amount=<?= $amount; ?>&oid=<?= $order_id; ?>" 
         class="btn success-btn">Simulate Success</a>
      
      <a href="khalti_failure.php" 
         class="btn failure-btn">Simulate Failure</a>
   </div>
   
   <p style="margin-top: 20px; font-size: 12px; color: #666;">
      For production, replace with actual Khalti integration
   </p>
</div>

</body>
</html>