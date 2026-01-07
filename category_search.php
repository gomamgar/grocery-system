<?php

@include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

if(isset($_POST['add_to_wishlist'])){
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

if(isset($_POST['add_to_cart'])){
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
   <title>category search</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="search-form">
   <form action="" method="POST">
      <input type="text" name="search_category" placeholder="search categories..." class="box">
      <select name="category_filter" class="box">
         <option value="">All Categories</option>
         <?php
            $select_all_categories = $conn->prepare("SELECT * FROM `categories`");
            $select_all_categories->execute();
            while($fetch_all_category = $select_all_categories->fetch(PDO::FETCH_ASSOC)){
         ?>
         <option value="<?= $fetch_all_category['name']; ?>" <?= (isset($_POST['category_filter']) && $_POST['category_filter'] == $fetch_all_category['name']) ? 'selected' : ''; ?>>
            <?= ucfirst($fetch_all_category['name']); ?>
         </option>
         <?php } ?>
      </select>
      <input type="submit" name="submit" value="search" class="btn">
   </form>
</section>

<section class="home-category">
   <h1 class="title">all categories</h1>
   <div class="box-container">
   <?php
      if(isset($_POST['submit'])){
         $search_item = $_POST['search_category'];
         $search_item = filter_var($search_item, FILTER_SANITIZE_STRING);
         $category_filter = $_POST['category_filter'];
         $category_filter = filter_var($category_filter, FILTER_SANITIZE_STRING);
         
         if(!empty($category_filter)){
            $select_categories = $conn->prepare("SELECT * FROM `categories` WHERE name = ?");
            $select_categories->execute([$category_filter]);
         }elseif(!empty($search_item)){
            $select_categories = $conn->prepare("SELECT * FROM `categories` WHERE name LIKE '%{$search_item}%'");
            $select_categories->execute();
         }else{
            $select_categories = $conn->prepare("SELECT * FROM `categories`");
            $select_categories->execute();
         }
      }else{
         $select_categories = $conn->prepare("SELECT * FROM `categories`");
         $select_categories->execute();
      }
      
      if($select_categories->rowCount() > 0){
         while($fetch_category = $select_categories->fetch(PDO::FETCH_ASSOC)){
   ?>
      <div class="box">
         <img src="uploaded_img/<?= $fetch_category['image']; ?>" alt="">
         <h3><?= $fetch_category['name']; ?></h3>
         <p><?= $fetch_category['description']; ?></p>
         <a href="category.php?category=<?= $fetch_category['name']; ?>" class="btn">Shop <?= ucfirst($fetch_category['name']); ?></a>
      </div>
   <?php
         }
      }else{
         echo '<p class="empty">no categories found!</p>';
      }
   ?>
   </div>
</section>

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>