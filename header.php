<?php

if(isset($message) && is_array($message)){
   foreach($message as $msg){
      echo '
      <div class="message">
         <span>'.$msg.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<header class="header">

   <div class="flex">

      <a href="home.php" class="logo">MeroKirana<span>.</span></a>

      <nav class="navbar">
         <a href="home.php">home</a>
         <a href="shop.php">shop</a>
         <a href="category_search.php">categories</a>
         <a href="deals.php">deals</a>
         <a href="orders.php">orders</a>
         <a href="about.php">about</a>
         <a href="contact.php">contact</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <a href="search_page.php" class="fas fa-search"></a>
         <?php
            if(isset($user_id)){
               $count_cart_items = $conn->prepare("SELECT * FROM `cart` WHERE user_id = ?");
               $count_cart_items->execute([$user_id]);
               $count_wishlist_items = $conn->prepare("SELECT * FROM `wishlist` WHERE user_id = ?");
               $count_wishlist_items->execute([$user_id]);
               $cart_count = $count_cart_items->rowCount();
               $wishlist_count = $count_wishlist_items->rowCount();
            } else {
               $cart_count = 0;
               $wishlist_count = 0;
            }
         ?>
         <a href="<?= isset($user_id) ? 'wishlist.php' : 'login.php'; ?>"><i class="fas fa-heart"></i><span>(<?= $wishlist_count; ?>)</span></a>
         <a href="<?= isset($user_id) ? 'cart.php' : 'login.php'; ?>"><i class="fas fa-shopping-cart"></i><span>(<?= $cart_count; ?>)</span></a>
      </div>

      <div class="profile">
         <?php
            if(isset($user_id)){
               $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
               $select_profile->execute([$user_id]);
               $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="">
         <p><?= $fetch_profile['name']; ?></p>
         <a href="user_profile_update.php" class="btn">update profile</a>
         <a href="logout.php" class="delete-btn">logout</a>
         <?php } else { ?>
         <img src="uploaded_img/pic-1.png" alt="">
         <p>Guest User</p>
         <?php } ?>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="option-btn">register</a>
         </div>
      </div>

   </div>

</header>