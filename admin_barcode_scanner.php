<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
}

$product_found = false;
$product_data = null;

// Handle barcode search
if(isset($_POST['search_barcode'])){
   $barcode = filter_var($_POST['barcode'], FILTER_SANITIZE_STRING);
   
   $search_product = $conn->prepare("SELECT * FROM `products` WHERE barcode = ?");
   $search_product->execute([$barcode]);
   
   if($search_product->rowCount() > 0){
      $product_found = true;
      $product_data = $search_product->fetch(PDO::FETCH_ASSOC);
   }
}

// Handle adding stock to existing product
if(isset($_POST['add_stock'])){
   $product_id = $_POST['product_id'];
   $quantity = $_POST['quantity'];
   $expiry_date = $_POST['expiry_date'];
   
   $add_inventory = $conn->prepare("INSERT INTO `inventory`(product_id, quantity, expiry_date) VALUES(?,?,?)");
   $add_inventory->execute([$product_id, $quantity, $expiry_date]);
   $message[] = 'Stock added successfully!';
}

// Handle creating new product
if(isset($_POST['create_product'])){
   $barcode = $_POST['barcode'];
   $name = $_POST['name'];
   $brand = $_POST['brand'];
   $price = $_POST['price'];
   $category = $_POST['category'];
   $quantity = $_POST['quantity'];
   $expiry_date = $_POST['expiry_date'];
   
   $image = $_FILES['image']['name'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   
   $insert_product = $conn->prepare("INSERT INTO `products`(name, brand, category, price, barcode, image) VALUES(?,?,?,?,?,?)");
   $insert_product->execute([$name, $brand, $category, $price, $barcode, $image]);
   
   $product_id = $conn->lastInsertId();
   
   $add_inventory = $conn->prepare("INSERT INTO `inventory`(product_id, quantity, expiry_date) VALUES(?,?,?)");
   $add_inventory->execute([$product_id, $quantity, $expiry_date]);
   
   move_uploaded_file($image_tmp_name, $image_folder);
   $message[] = 'New product created and stock added!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Barcode Scanner - MeroKirana Admin</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
   <style>
   .scanner-container {
      max-width: 80rem;
      margin: 2rem auto;
      padding: 2rem;
   }
   
   .barcode-scanner {
      background: var(--white);
      padding: 3rem;
      border-radius: 1rem;
      box-shadow: var(--box-shadow);
      margin-bottom: 2rem;
   }
   
   .scanner-input {
      display: flex;
      gap: 1rem;
      align-items: center;
      margin-bottom: 2rem;
   }
   
   .barcode-input {
      flex: 1;
      padding: 1.5rem;
      font-size: 2rem;
      font-family: monospace;
      letter-spacing: 3px;
      border: 2px solid var(--orange);
      border-radius: 0.5rem;
      text-align: center;
   }
   
   .scan-btn {
      padding: 1.5rem 2rem;
      background: var(--orange);
      color: var(--white);
      border: none;
      border-radius: 0.5rem;
      font-size: 1.6rem;
      cursor: pointer;
   }
   
   .product-found {
      background: var(--light-bg);
      padding: 2rem;
      border-radius: 1rem;
      border-left: 5px solid var(--green);
   }
   
   .product-details {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(20rem, 1fr));
      gap: 1rem;
      margin: 1rem 0;
   }
   
   .detail-item {
      background: var(--white);
      padding: 1rem;
      border-radius: 0.5rem;
   }
   
   .stock-form {
      background: var(--white);
      padding: 2rem;
      border-radius: 1rem;
      margin-top: 2rem;
   }
   
   .new-product-form {
      background: var(--white);
      padding: 2rem;
      border-radius: 1rem;
      border-left: 5px solid var(--red);
   }
   </style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="scanner-container">
   <div class="barcode-scanner">
      <h1><i class="fas fa-barcode"></i> Barcode Scanner</h1>
      <p>Scan or enter barcode to search/add products</p>
      
      <form method="POST" class="scanner-input">
         <input type="text" name="barcode" class="barcode-input" placeholder="8901030789012" 
                value="<?= isset($_POST['barcode']) ? $_POST['barcode'] : ''; ?>" 
                autofocus required>
         <button type="submit" name="search_barcode" class="scan-btn">
            <i class="fas fa-search"></i> Search
         </button>
      </form>
   </div>

   <?php if($product_found && $product_data): ?>
   <!-- Product Found - Add Stock -->
   <div class="product-found">
      <h2><i class="fas fa-check-circle"></i> Product Found!</h2>
      
      <div class="product-details">
         <div class="detail-item">
            <strong>Name:</strong> <?= $product_data['name']; ?>
         </div>
         <div class="detail-item">
            <strong>Brand:</strong> <?= $product_data['brand'] ?: 'N/A'; ?>
         </div>
         <div class="detail-item">
            <strong>Price:</strong> रु<?= $product_data['price']; ?>
         </div>
         <div class="detail-item">
            <strong>Category:</strong> <?= $product_data['category']; ?>
         </div>
      </div>
      
      <div class="stock-form">
         <h3>Add Stock</h3>
         <form method="POST">
            <input type="hidden" name="product_id" value="<?= $product_data['id']; ?>">
            <div class="flex">
               <div class="inputBox">
                  <input type="number" name="quantity" class="box" required placeholder="Enter quantity" min="1">
               </div>
               <div class="inputBox">
                  <input type="date" name="expiry_date" class="box" placeholder="Expiry date (optional)">
               </div>
            </div>
            <button type="submit" name="add_stock" class="btn">
               <i class="fas fa-plus"></i> Add Stock
            </button>
         </form>
      </div>
   </div>
   
   <?php elseif(isset($_POST['search_barcode'])): ?>
   <!-- Product Not Found - Create New -->
   <div class="new-product-form">
      <h2><i class="fas fa-plus-circle"></i> Product Not Found - Create New</h2>
      
      <form method="POST" enctype="multipart/form-data">
         <input type="hidden" name="barcode" value="<?= $_POST['barcode']; ?>">
         
         <div class="flex">
            <div class="inputBox">
               <input type="text" name="name" class="box" required placeholder="Product Name">
               <input type="text" name="brand" class="box" placeholder="Brand (optional)">
            </div>
            <div class="inputBox">
               <input type="number" name="price" class="box" required placeholder="Price" min="0">
               <select name="category" class="box" required>
                  <option value="">Select Category</option>
                  <option value="fruits">Fruits</option>
                  <option value="vegetables">Vegetables</option>
                  <option value="meat">Meat</option>
                  <option value="fish">Fish</option>
                  <option value="dairy">Dairy</option>
                  <option value="bakery">Bakery</option>
                  <option value="beverages">Beverages</option>
               </select>
            </div>
         </div>
         
         <div class="flex">
            <div class="inputBox">
               <input type="number" name="quantity" class="box" required placeholder="Initial Stock" min="1">
               <input type="date" name="expiry_date" class="box" placeholder="Expiry Date (optional)">
            </div>
            <div class="inputBox">
               <input type="file" name="image" class="box" accept="image/*" required>
            </div>
         </div>
         
         <button type="submit" name="create_product" class="btn">
            <i class="fas fa-save"></i> Create Product & Add Stock
         </button>
      </form>
   </div>
   <?php endif; ?>
</section>

<script>
// Auto-focus barcode input and handle enter key
document.querySelector('.barcode-input').addEventListener('keypress', function(e) {
   if (e.key === 'Enter') {
      document.querySelector('.scan-btn').click();
   }
});

// Simulate barcode scanner input (removes focus issues)
document.querySelector('.barcode-input').addEventListener('input', function(e) {
   if (e.target.value.length >= 8) {
      // Auto-submit when barcode length is sufficient
      setTimeout(() => {
         if (e.target.value.length >= 8) {
            document.querySelector('.scan-btn').click();
         }
      }, 500);
   }
});
</script>

<script src="js/script.js"></script>
</body>
</html>