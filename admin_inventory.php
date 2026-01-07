<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Inventory Management - MeroKirana Admin</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="show-products">
   <h1 class="title">Inventory Management</h1>
   
   <div class="box-container">
   <?php
   $show_inventory = $conn->prepare("
      SELECT p.*, i.quantity, i.expiry_date, i.created_at as stock_added 
      FROM `products` p 
      LEFT JOIN `inventory` i ON p.id = i.product_id 
      ORDER BY p.name
   ");
   $show_inventory->execute();
   
   if($show_inventory->rowCount() > 0){
      while($item = $show_inventory->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <div class="price">रु<?= $item['price']; ?>/-</div>
      <img src="uploaded_img/<?= $item['image']; ?>" alt="">
      <div class="name"><?= $item['name']; ?></div>
      <?php if($item['barcode']): ?>
      <div class="barcode">Barcode: <?= $item['barcode']; ?></div>
      <?php endif; ?>
      <div class="cat"><?= $item['category']; ?></div>
      
      <div class="stock-info">
         <div class="stock-level <?= ($item['quantity'] ?? 0) < 10 ? 'low-stock' : 'good-stock'; ?>">
            <i class="fas fa-boxes"></i> Stock: <?= $item['quantity'] ?? 0; ?>
         </div>
         <?php if($item['expiry_date']): ?>
         <div class="expiry-date">
            <i class="fas fa-calendar"></i> Expires: <?= date('M d, Y', strtotime($item['expiry_date'])); ?>
         </div>
         <?php endif; ?>
      </div>
      
      <div class="flex-btn">
         <a href="admin_barcode_scanner.php" class="option-btn">Add Stock</a>
         <a href="admin_update_product.php?update=<?= $item['id']; ?>" class="option-btn">Edit</a>
      </div>
   </div>
   <?php
      }
   }else{
      echo '<p class="empty">No products in inventory!</p>';
   }
   ?>
   </div>
</section>

<style>
.stock-info {
   margin: 1rem 0;
}

.stock-level {
   padding: 0.5rem;
   border-radius: 0.3rem;
   margin: 0.5rem 0;
   font-weight: bold;
}

.good-stock {
   background: var(--green);
   color: var(--white);
}

.low-stock {
   background: var(--red);
   color: var(--white);
}

.expiry-date {
   font-size: 1.4rem;
   color: var(--orange);
   margin: 0.5rem 0;
}
</style>

<script src="js/script.js"></script>
</body>
</html>