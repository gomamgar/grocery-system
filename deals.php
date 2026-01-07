<?php
@include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:login.php');
}

if(isset($_POST['add_to_cart'])){
   $pid = $_POST['pid'];
   $p_name = $_POST['p_name'];
   $p_price = $_POST['p_price'];
   $p_image = $_POST['p_image'];
   $p_qty = $_POST['p_qty'];

   $check_cart = $conn->prepare("SELECT * FROM `cart` WHERE name = ? AND user_id = ?");
   $check_cart->execute([$p_name, $user_id]);

   if($check_cart->rowCount() > 0){
      $message[] = 'Already added to cart!';
   }else{
      $insert_cart = $conn->prepare("INSERT INTO `cart`(user_id, pid, name, price, quantity, image) VALUES(?,?,?,?,?,?)");
      $insert_cart->execute([$user_id, $pid, $p_name, $p_price, $p_qty, $p_image]);
      $message[] = 'Added to cart!';
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Deals & Offers - MeroKirana</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/deals.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="deals-hero">
   <h1><i class="fas fa-fire"></i> Hot Deals & Offers</h1>
   <p>Save big on your favorite groceries with our exclusive deals</p>
</section>

<section class="flash-deals">
   <div class="container">
      <h2 class="title" style="text-align: center; color: var(--red);">
         <i class="fas fa-bolt"></i> Flash Sale - Limited Time!
      </h2>
      
      <div class="countdown">
         <div class="countdown-item">
            <div class="countdown-number" id="hours">12</div>
            <div>Hours</div>
         </div>
         <div class="countdown-item">
            <div class="countdown-number" id="minutes">30</div>
            <div>Minutes</div>
         </div>
         <div class="countdown-item">
            <div class="countdown-number" id="seconds">45</div>
            <div>Seconds</div>
         </div>
      </div>
      
      <div class="products">
         <div class="box-container deals-grid">
            <?php
            $flash_products = $conn->prepare("SELECT p.*, d.discount_percentage FROM `products` p INNER JOIN `deals` d ON d.product_id = p.id WHERE d.is_active = 1 AND d.deal_type = 'flash' AND CURDATE() BETWEEN d.start_date AND d.end_date ORDER BY d.created_at DESC LIMIT 4");
            $flash_products->execute();
            if($flash_products->rowCount() > 0){
               while($product = $flash_products->fetch(PDO::FETCH_ASSOC)):
            ?>
            <form action="" class="box offer-card" method="POST">
               <div class="offer-badge"><?= $product['discount_percentage']; ?>% OFF</div>
               <div class="price">रु<span><?= $product['price']; ?></span>/-</div>
               <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye"></a>
               <img src="uploaded_img/<?= $product['image']; ?>" alt="">
               <div class="name"><?= $product['name']; ?></div>
               <div class="original-price">
                  रु<?= round($product['price'] * 1.3); ?>/-
               </div>
               <input type="hidden" name="pid" value="<?= $product['id']; ?>">
               <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
               <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
               <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
               <input type="number" min="1" value="1" name="p_qty" class="qty">
               <input type="submit" value="add to cart" class="btn" name="add_to_cart">
            </form>
            <?php endwhile; }
            else {
               $flash_products = $conn->prepare("SELECT * FROM `products` LIMIT 4");
               $flash_products->execute();
               while($product = $flash_products->fetch(PDO::FETCH_ASSOC)):
            ?>
            <form action="" class="box offer-card" method="POST">
               <div class="offer-badge">30% OFF</div>
               <div class="price">रु<span><?= $product['price']; ?></span>/-</div>
               <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye"></a>
               <img src="uploaded_img/<?= $product['image']; ?>" alt="">
               <div class="name"><?= $product['name']; ?></div>
               <div class="original-price">
                  रु<?= round($product['price'] * 1.3); ?>/-
               </div>
               <input type="hidden" name="pid" value="<?= $product['id']; ?>">
               <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
               <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
               <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
               <input type="number" min="1" value="1" name="p_qty" class="qty">
               <input type="submit" value="add to cart" class="btn" name="add_to_cart">
            </form>
            <?php endwhile; } ?>
         </div>
      </div>
   </div>
</section>

<section class="bulk-offers">
   <div class="bulk-card">
      <i class="fas fa-shopping-basket"></i>
      <h3>Buy 2 Get 1 Free</h3>
      <p>On selected fruits and vegetables</p>
      <a href="category.php?category=fruits" class="btn">Shop Now</a>
   </div>
   
   <div class="bulk-card orange">
      <i class="fas fa-percent"></i>
      <h3>Flat 20% Off</h3>
      <p>On orders above रु 2000</p>
      <a href="shop.php" class="btn">Shop Now</a>
   </div>
   
   <div class="bulk-card red">
      <i class="fas fa-truck"></i>
      <h3>Free Delivery</h3>
      <p>On orders above रु 1500</p>
      <a href="shop.php" class="btn">Shop Now</a>
   </div>
</section>

   <div class="products deals-products">
   <h1 class="title">Weekly Special Offers</h1>
   <div class="box-container deals-grid">
      <?php
      $special_products = $conn->prepare("SELECT p.*, d.discount_percentage FROM `products` p INNER JOIN `deals` d ON d.product_id = p.id WHERE d.is_active = 1 AND d.deal_type = 'special' AND CURDATE() BETWEEN d.start_date AND d.end_date ORDER BY d.created_at DESC LIMIT 8");
      $special_products->execute();
      if($special_products->rowCount() > 0){
         while($product = $special_products->fetch(PDO::FETCH_ASSOC)):
      ?>
      <form action="" class="box offer-card" method="POST">
         <div class="offer-badge"><?= $product['discount_percentage']; ?>% OFF</div>
         <div class="price">रु<span><?= $product['price']; ?></span>/-</div>
         <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye"></a>
         <img src="uploaded_img/<?= $product['image']; ?>" alt="">
         <div class="name"><?= $product['name']; ?></div>
         <input type="hidden" name="pid" value="<?= $product['id']; ?>">
         <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
         <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
         <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
         <input type="number" min="1" value="1" name="p_qty" class="qty">
         <input type="submit" value="add to cart" class="btn" name="add_to_cart">
      </form>
      <?php endwhile; }
      else {
         $special_products = $conn->prepare("SELECT * FROM `products` ORDER BY RAND() LIMIT 8");
         $special_products->execute();
         while($product = $special_products->fetch(PDO::FETCH_ASSOC)):
      ?>
      <form action="" class="box offer-card" method="POST">
         <div class="offer-badge">15% OFF</div>
         <div class="price">रु<span><?= $product['price']; ?></span>/-</div>
         <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye"></a>
         <img src="uploaded_img/<?= $product['image']; ?>" alt="">
         <div class="name"><?= $product['name']; ?></div>
         <input type="hidden" name="pid" value="<?= $product['id']; ?>">
         <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
         <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
         <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
         <input type="number" min="1" value="1" name="p_qty" class="qty">
         <input type="submit" value="add to cart" class="btn" name="add_to_cart">
      </form>
      <?php endwhile; } ?>
   </div>
</div>

<?php include 'footer.php'; ?>

<script>
// Countdown timer
function updateCountdown() {
   const now = new Date().getTime();
   const endTime = now + (12 * 60 * 60 * 1000) + (30 * 60 * 1000) + (45 * 1000);
   
   setInterval(function() {
      const now = new Date().getTime();
      const distance = endTime - now;
      
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);
      
      document.getElementById("hours").innerHTML = hours;
      document.getElementById("minutes").innerHTML = minutes;
      document.getElementById("seconds").innerHTML = seconds;
      
      if (distance < 0) {
         document.getElementById("hours").innerHTML = "0";
         document.getElementById("minutes").innerHTML = "0";
         document.getElementById("seconds").innerHTML = "0";
      }
   }, 1000);
}

updateCountdown();
</script>
<script src="js/script.js"></script>
</body>
</html>