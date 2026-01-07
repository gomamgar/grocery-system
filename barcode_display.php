<?php
@include 'config.php';
@include 'barcode_generator.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
   exit;
}

$product_id = $_GET['pid'] ?? '';

if(!$product_id) {
    header('location:shop.php');
    exit;
}

// Get product details
$select_product = $conn->prepare("SELECT * FROM `products` WHERE id = ?");
$select_product->execute([$product_id]);
$product = $select_product->fetch(PDO::FETCH_ASSOC);

if(!$product) {
    header('location:shop.php');
    exit;
}

$barcode = BarcodeGenerator::generateProductBarcode($product_id);
$barcode_svg = BarcodeGenerator::generateBarcodeSVG($barcode);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Product Barcode</title>
   <link rel="stylesheet" href="css/style.css">
   <style>
   .barcode-container {
      min-height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 2rem;
   }
   .barcode-box {
      background: white;
      padding: 3rem;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 500px;
      width: 90%;
   }
   .product-info {
      margin-bottom: 2rem;
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 8px;
   }
   .barcode-display {
      margin: 2rem 0;
      padding: 1rem;
      background: white;
      border: 2px solid #ddd;
      border-radius: 8px;
   }
   .print-btn {
      background: #28a745;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin: 10px;
      text-decoration: none;
      display: inline-block;
   }
   .print-btn:hover {
      background: #218838;
   }
   @media print {
      body * { visibility: hidden; }
      .barcode-box, .barcode-box * { visibility: visible; }
      .barcode-box { position: absolute; left: 0; top: 0; }
      .print-btn { display: none; }
   }
   </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="barcode-container">
   <div class="barcode-box">
      <h2>Product Barcode</h2>
      
      <div class="product-info">
         <h3><?= htmlspecialchars($product['name']); ?></h3>
         <p><strong>Category:</strong> <?= htmlspecialchars($product['category']); ?></p>
         <p><strong>Price:</strong> रु<?= $product['price']; ?>/-</p>
         <p><strong>Product ID:</strong> <?= $product['id']; ?></p>
      </div>
      
      <div class="barcode-display">
         <?= $barcode_svg; ?>
      </div>
      
      <div class="actions">
         <button onclick="window.print()" class="print-btn">Print Barcode</button>
         <a href="shop.php" class="option-btn">Back to Shop</a>
      </div>
   </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>