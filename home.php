<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'] ?? null;

if(!isset($user_id)){
   // Allow guest access to home page
}

if(isset($_POST['add_to_wishlist']) && isset($user_id)){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);

   $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
   $check_wishlist_numbers->execute([$p_name, $user_id]);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_wishlist_numbers->rowCount() > 0){
      $message[] = 'already added to wishlist!';
   }elseif($check_cart_numbers->rowCount() > 0){
      $message[] = 'already added to cart!';
   }else{
      $insert_wishlist = $conn->prepare("INSERT INTO `wishlist`(user_id, pid, name, price, image) VALUES(?,?,?,?,?)");
      $insert_wishlist->execute([$user_id, $pid, $p_name, $p_price, $p_image]);
      $message[] = 'added to wishlist!';
   }

}

if(isset($_POST['add_to_cart']) && isset($user_id)){

   $pid = $_POST['pid'];
   $pid = filter_var($pid, FILTER_SANITIZE_STRING);
   $p_name = $_POST['p_name'];
   $p_name = filter_var($p_name, FILTER_SANITIZE_STRING);
   $p_price = $_POST['p_price'];
   $p_price = filter_var($p_price, FILTER_SANITIZE_STRING);
   $p_image = $_POST['p_image'];
   $p_image = filter_var($p_image, FILTER_SANITIZE_STRING);
   $p_qty = $_POST['p_qty'];
   $p_qty = filter_var($p_qty, FILTER_SANITIZE_STRING);

   $check_cart_numbers = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart_numbers->execute([$p_name, $user_id]);

   if($check_cart_numbers->rowCount() > 0){
      $message[] = 'already added to cart!';
   }else{

      $check_wishlist_numbers = $conn->prepare("SELECT * FROM `wishlist` WHERE name = ? AND user_id = ?");
      $check_wishlist_numbers->execute([$p_name, $user_id]);

      if($check_wishlist_numbers->rowCount() > 0){
         $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE name = ? AND user_id = ?");
         $delete_wishlist->execute([$p_name, $user_id]);
      }

      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'added to cart!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>home page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/animations.css">
   <link rel="stylesheet" href="css/merokirana.css">
   <style>
   .home-category .box-container {
      grid-template-columns: repeat(4, 1fr);
      gap: 1.5rem;
   }
   .home-category .box {
      height: 35rem;
   }
   .see-more {
      text-align: center;
      margin-top: 2rem;
   }
   </style>

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="home-bg">

   <section class="home">

      <div class="content">
         <span>Fresh • Fast • Affordable</span>
         <h3>Your Neighborhood Online Grocery Store</h3>
         <p>Get fresh groceries, vegetables, fruits, and daily essentials delivered to your doorstep. Fast delivery, secure payments, and quality guaranteed.</p>
         <div class="hero-buttons">
            <a href="shop.php" class="btn">Shop Now</a>
            
         </div>
      </div>

   </section>

</div>

<section class="home-category">

   <h1 class="title">Shop by Category</h1>

   <div class="box-container">

   <?php
      $select_categories = $conn->prepare("SELECT * FROM `categories` LIMIT 4");
      $select_categories->execute();
      if($select_categories->rowCount() > 0){
         while($fetch_category = $select_categories->fetch(PDO::FETCH_ASSOC)){
   ?>
      <div class="box">
         <img src="uploaded_img/<?= $fetch_category['image']; ?>" alt="">
         <h3><?= ucfirst($fetch_category['name']); ?></h3>
         <p><?= $fetch_category['description']; ?></p>
         <a href="category.php?category=<?= $fetch_category['name']; ?>" class="btn">Shop <?= ucfirst($fetch_category['name']); ?></a>
      </div>
   <?php
         }
      }else{
         echo '<p class="empty">No categories available!</p>';
      }
   ?>

   </div>

   <div class="see-more">
      <a href="category_search.php" class="btn">See All Categories</a>
   </div>

</section>

<section class="products">

   <h1 class="title">Latest Products</h1>

   <div class="box-container">

   <?php
      $select_products = $conn->prepare("SELECT * FROM `products` ORDER BY id DESC LIMIT 6");
      $select_products->execute();
      if($select_products->rowCount() > 0){
         while($fetch_products = $select_products->fetch(PDO::FETCH_ASSOC)){ 
   ?>
   <form action="" class="box" method="POST" onclick="window.location.href='view_page.php?pid=<?= $fetch_products['id']; ?>'">
      <div class="price">रु<span><?= $fetch_products['price']; ?></span>/-</div>
      <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
      <div class="name"><?= $fetch_products['name']; ?></div>
      <input type="hidden" name="pid" value="<?= $fetch_products['id']; ?>">
      <input type="hidden" name="p_name" value="<?= $fetch_products['name']; ?>">
      <input type="hidden" name="p_price" value="<?= $fetch_products['price']; ?>">
      <input type="hidden" name="p_image" value="<?= $fetch_products['image']; ?>">
      <input type="number" min="1" value="1" name="p_qty" class="qty" onclick="event.stopPropagation()">
      <input type="submit" value="add to wishlist" class="option-btn" name="add_to_wishlist" onclick="event.stopPropagation()">
      <input type="submit" value="add to cart" class="btn" name="add_to_cart" onclick="event.stopPropagation()">
   </form>
   <?php
      }
   }else{
      echo '<p class="empty">no products added yet!</p>';
   }
   ?>

   </div>

</section>

<section class="features">
   <div class="box-container">
      <div class="box">
         <i class="fas fa-shipping-fast"></i>
         <h3>Fast Delivery</h3>
         <p>Same day delivery within Kathmandu Valley</p>
      </div>
      <div class="box">
         <i class="fas fa-shield-alt"></i>
         <h3>Quality Assured</h3>
         <p>100% fresh and quality guaranteed products</p>
      </div>
      <div class="box">
         <i class="fas fa-credit-card"></i>
         <h3>Secure Payment</h3>
         <p>Multiple payment options including eSewa, Khalti</p>
      </div>
      <div class="box">
         <i class="fas fa-headset"></i>
         <h3>24/7 Support</h3>
         <p>Customer support available round the clock</p>
      </div>
   </div>
</section>

<div class="quick-actions">
   <a href="cart.php" class="action-btn" title="View Cart">
      <i class="fas fa-shopping-cart"></i>
   </a>
   <a href="deals.php" class="action-btn" title="Hot Deals">
      <i class="fas fa-fire"></i>
   </a>
   <a href="search_page.php" class="action-btn" title="Search">
      <i class="fas fa-search"></i>
   </a>
</div>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>