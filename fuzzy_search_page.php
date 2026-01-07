<?php
@include 'config.php';
@include 'fuzzy_search.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
};

$search_query = '';
$search_results = array();

if(isset($_POST['search']) || isset($_GET['query'])) {
    $search_query = $_POST['search_query'] ?? $_GET['query'] ?? '';
    $search_query = filter_var($search_query, FILTER_SANITIZE_STRING);
    
    if(!empty($search_query)) {
        $search_results = FuzzySearch::searchProducts($conn, $search_query, 50);
    }
}

// Add to wishlist functionality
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

// Add to cart functionality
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
   <title>Fuzzy Search</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
   <link rel="stylesheet" href="css/animations.css">
</head>
<body>
   
<?php include 'header.php'; ?>

<section class="search-form">
   <form action="" method="POST">
      <input type="text" name="search_query" placeholder="Search products (fuzzy search enabled)..." class="box" value="<?= htmlspecialchars($search_query); ?>" required>
      <input type="submit" name="search" value="search" class="btn">
   </form>
</section>

<?php if(!empty($search_query)): ?>
<section class="products">
   <h1 class="title">Search Results for "<?= htmlspecialchars($search_query); ?>"</h1>
   
   <?php if(!empty($search_results)): ?>
   <p style="text-align: center; margin-bottom: 2rem; color: #666;">
      Found <?= count($search_results); ?> results with fuzzy matching
   </p>
   
   <div class="box-container">
   <?php foreach($search_results as $product): ?>
   <form action="" class="box" method="POST">
      <div class="price">रु<span><?= $product['price']; ?></span>/-</div>
      <div class="score">Match: <?= round($product['score']); ?>%</div>
      <a href="view_page.php?pid=<?= $product['id']; ?>" class="fas fa-eye"></a>
      <img src="uploaded_img/<?= $product['image']; ?>" alt="">
      <div class="name"><?= $product['name']; ?></div>
      <input type="hidden" name="pid" value="<?= $product['id']; ?>">
      <input type="hidden" name="p_name" value="<?= $product['name']; ?>">
      <input type="hidden" name="p_price" value="<?= $product['price']; ?>">
      <input type="hidden" name="p_image" value="<?= $product['image']; ?>">
      <input type="number" min="1" value="1" name="p_qty" class="qty">
      <input type="submit" value="add to wishlist" class="option-btn" name="add_to_wishlist">
      <input type="submit" value="add to cart" class="btn" name="add_to_cart">
   </form>
   <?php endforeach; ?>
   </div>
   
   <?php else: ?>
   <p class="empty">No products found for "<?= htmlspecialchars($search_query); ?>"</p>
   <?php endif; ?>
</section>
<?php endif; ?>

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

<?php include 'footer.php'; ?>
<script src="js/script.js"></script>
</body>
</html>