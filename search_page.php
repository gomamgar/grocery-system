<?php

@include 'config.php';
@include 'fuzzy_search.php';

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
   <title>search page</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/animations.css">
   <style>
   .score {
      position: absolute;
      top: 1rem;
      right: 6rem;
      background: #007bff;
      color: white;
      padding: 0.5rem;
      border-radius: 0.3rem;
      font-size: 1.2rem;
      font-weight: bold;
   }
   </style>

   <style>
   .search-suggestions {
      position: relative;
      max-width: 800px;
      margin: 0 auto;
      background: var(--white);
      border: var(--border);
      border-radius: 0.5rem;
      box-shadow: var(--box-shadow);
      display: none;
      z-index: 1000;
   }
   
   .suggestion-item {
      padding: 1.5rem;
      border-bottom: 1px solid var(--light-bg);
      cursor: pointer;
      font-size: 1.6rem;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 1.5rem;
   }
   
   .suggestion-item img {
      width: 6rem;
      height: 6rem;
      object-fit: cover;
      border-radius: 0.5rem;
   }
   
   .suggestion-details {
      flex: 1;
   }
   
   .suggestion-name {
      font-weight: bold;
      color: var(--black);
      margin-bottom: 0.5rem;
   }
   
   .suggestion-price {
      color: var(--red);
      font-weight: bold;
      font-size: 1.4rem;
   }
   
   .suggestion-category {
      color: var(--green);
      font-size: 1.2rem;
      text-transform: capitalize;
   }
   
   .suggestion-item:hover {
      background: var(--light-bg);
      color: var(--green);
   }
   
   .suggestion-item:last-child {
      border-bottom: none;
   }
   </style>

</head>
<body>
   
<?php include 'header.php'; ?>

<section class="search-form">

   <form action="" method="POST">
      <input type="text" class="box" name="search_box" id="searchInput" placeholder="search products....." autocomplete="off">
      <input type="submit" name="search_btn" value="search" class="btn">
   </form>

</section>

<section class="products" id="liveResults" style="padding-top: 0; min-height:100vh;">
   <div class="box-container" id="liveProductContainer">
      <!-- Live search results will appear here -->
   </div>
</section>

<?php



?>

<section class="products" style="padding-top: 0; min-height:100vh;">

   <div class="box-container">

   <?php
      if(isset($_POST['search_btn'])){
      $search_box = $_POST['search_box'];
      $search_box = filter_var($search_box, FILTER_SANITIZE_STRING);
      
      // Use fuzzy search instead of basic LIKE query
      $search_results = FuzzySearch::searchProducts($conn, $search_box, 50);
      
      if(!empty($search_results)){
         echo '<h1 class="title">Search Results (' . count($search_results) . ' found)</h1>';
         foreach($search_results as $fetch_products){ 
   ?>
   <form action="" class="box" method="POST" onclick="window.location.href='view_page.php?pid=<?= $fetch_products['id']; ?>'">
      <div class="price">रु<span><?= $fetch_products['price']; ?></span>/-</div>
      <?php if($fetch_products['score'] < 80): ?>
      <div class="score">Match: <?= round($fetch_products['score']); ?>%</div>
      <?php endif; ?>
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
         echo '<p class="empty">No results found for "' . htmlspecialchars($search_box) . '"</p>';
      }
      
   };
   ?>

   </div>

</section>

<script>
const searchInput = document.getElementById('searchInput');
const liveProductContainer = document.getElementById('liveProductContainer');
const liveResults = document.getElementById('liveResults');

searchInput.addEventListener('input', function() {
   const query = this.value.trim();
   
   if(query.length >= 1) {
      fetch('search_suggestions.php', {
         method: 'POST',
         headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
         },
         body: 'query=' + encodeURIComponent(query)
      })
      .then(response => response.json())
      .then(data => {
         displayLiveResults(data);
      })
      .catch(error => {
         console.error('Error:', error);
      });
   } else {
      liveProductContainer.innerHTML = '';
   }
});

function displayLiveResults(products) {
   if(products.length > 0) {
      let html = '';
      products.forEach(product => {
         html += `
         <form action="" class="box" method="POST" onclick="window.location.href='view_page.php?pid=${product.id}'">
            <div class="price">रु<span>${product.price}</span>/-</div>
            <a href="view_page.php?pid=${product.id}" class="fas fa-eye"></a>
            <img src="uploaded_img/${product.image}" alt="">
            <div class="name">${product.name}</div>
            <input type="hidden" name="pid" value="${product.id}">
            <input type="hidden" name="p_name" value="${product.name}">
            <input type="hidden" name="p_price" value="${product.price}">
            <input type="hidden" name="p_image" value="${product.image}">
            <input type="number" min="1" value="1" name="p_qty" class="qty" onclick="event.stopPropagation()">
            <input type="submit" value="add to wishlist" class="option-btn" name="add_to_wishlist" onclick="event.stopPropagation()">
            <input type="submit" value="add to cart" class="btn" name="add_to_cart" onclick="event.stopPropagation()">
         </form>`;
      });
      liveProductContainer.innerHTML = html;
   } else {
      liveProductContainer.innerHTML = '<p class="empty">No products found!</p>';
   }
}
</script>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
<script src="js/navigation.js"></script>

</body>
</html>