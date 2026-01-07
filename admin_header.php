<?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>

<header class="header">

   <div class="flex">

      <a href="admin_page.php" class="logo">MeroKirana<span>Admin</span></a>

      <nav class="navbar">
         <a href="admin_page.php"><i class="fas fa-home"></i> Dashboard</a>
         <a href="admin_products.php"><i class="fas fa-box"></i> Products</a>
         <a href="admin_categories.php"><i class="fas fa-tags"></i> Categories</a>
         <a href="admin_deals.php"><i class="fas fa-fire"></i> Deals</a>
         <a href="admin_orders.php"><i class="fas fa-shopping-bag"></i> Orders</a>
         <a href="admin_users.php"><i class="fas fa-users"></i> Users</a>
         <a href="admin_contacts.php"><i class="fas fa-envelope"></i> Messages</a>
      </nav>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>

      <div class="profile">
         <?php
            $select_profile = $conn->prepare("SELECT * FROM `users` WHERE id = ?");
            $select_profile->execute([$admin_id]);
            $fetch_profile = $select_profile->fetch(PDO::FETCH_ASSOC);
         ?>
         <img src="uploaded_img/<?= $fetch_profile['image']; ?>" alt="">
         <p><?= $fetch_profile['name']; ?></p>
         <a href="admin_update_profile.php" class="btn">update profile</a>
         <a href="logout.php" class="delete-btn">logout</a>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="option-btn">register</a>
         </div>
      </div>

   </div>

</header>