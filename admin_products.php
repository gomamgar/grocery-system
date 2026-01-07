<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['add_product'])){

   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $price = $_POST['price'];
   $price = filter_var($price, FILTER_SANITIZE_STRING);
   $category = $_POST['category'];
   $category = filter_var($category, FILTER_SANITIZE_STRING);
   $details = $_POST['details'];
   $details = filter_var($details, FILTER_SANITIZE_STRING);

   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   $select_products = $conn->prepare("SELECT * FROM `products` WHERE name = ?");
   $select_products->execute([$name]);

   if($select_products->rowCount() > 0){
      $message[] = 'product name already exist!';
   }else{

      $insert_products = $conn->prepare("INSERT INTO `products`(name, category, details, price, image) VALUES(?,?,?,?,?)");
      $insert_products->execute([$name, $category, $details, $price, $image]);

      if($insert_products){
         if($image_size > 2000000){
            $message[] = 'image size is too large!';
         }else{
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'new product added!';
         }

      }

   }

};

if(isset($_GET['delete'])){

   $delete_id = $_GET['delete'];
   $select_delete_image = $conn->prepare("SELECT image FROM `products` WHERE id = ?");
   $select_delete_image->execute([$delete_id]);
   $fetch_delete_image = $select_delete_image->fetch(PDO::FETCH_ASSOC);
   unlink('uploaded_img/'.$fetch_delete_image['image']);
   $delete_products = $conn->prepare("DELETE FROM `products` WHERE id = ?");
   $delete_products->execute([$delete_id]);
   $delete_wishlist = $conn->prepare("DELETE FROM `wishlist` WHERE pid = ?");
   $delete_wishlist->execute([$delete_id]);
   $delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
   $delete_cart->execute([$delete_id]);
   header('location:admin_products.php');


}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>products</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="stylesheet" href="css/animations.css">
   
   <!-- QuaggaJS for barcode scanning -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/quagga/0.12.1/quagga.min.js"></script>

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="add-products">

   <h1 class="title">add new product</h1>

   <form action="" method="POST" enctype="multipart/form-data">
      <div class="flex">
         <div class="inputBox">
         <input type="text" name="name" id="productName" class="box" required placeholder="enter product name">
         <select name="category" class="box" required>
            <option value="" selected disabled>select category</option>
            <?php
               $select_categories = $conn->prepare("SELECT * FROM `categories`");
               $select_categories->execute();
               while($fetch_category = $select_categories->fetch(PDO::FETCH_ASSOC)){
            ?>
               <option value="<?= $fetch_category['name']; ?>"><?= $fetch_category['name']; ?></option>
            <?php } ?>
         </select>
         </div>
         <div class="inputBox">
         <input type="number" min="0" name="price" class="box" required placeholder="enter product price">
         <input type="file" name="image" required class="box" accept="image/jpg, image/jpeg, image/png">
         </div>
      </div>
      <textarea name="details" class="box" required placeholder="enter product details" cols="30" rows="10"></textarea>
      <div class="form-buttons">
         <button type="button" class="barcode-btn" onclick="startBarcodeScanner()">
            <i class="fas fa-barcode"></i> Scan Barcode
         </button>
         <input type="submit" class="btn" value="add product" name="add_product">
      </div>
   </form>

</section>

<section class="show-products">

   <h1 class="title">products added</h1>

   <div class="box-container">

   <?php
      $show_products = $conn->prepare("SELECT * FROM `products`");
      $show_products->execute();
      if($show_products->rowCount() > 0){
         while($fetch_products = $show_products->fetch(PDO::FETCH_ASSOC)){  
   ?>
   <div class="box">
      <div class="price">रु<?= $fetch_products['price']; ?>/-</div>
      <img src="uploaded_img/<?= $fetch_products['image']; ?>" alt="">
      <div class="name"><?= $fetch_products['name']; ?></div>
      <div class="cat"><?= $fetch_products['category']; ?></div>
      <div class="details"><?= $fetch_products['details']; ?></div>
      <div class="flex-btn">
         <a href="admin_update_product.php?update=<?= $fetch_products['id']; ?>" class="option-btn">update</a>
         <a href="admin_products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">delete</a>
      </div>
   </div>
   <?php
      }
   }else{
      echo '<p class="empty">now products added yet!</p>';
   }
   ?>

   </div>

</section>

<!-- Barcode Scanner Modal -->
<div id="barcodeModal" class="barcode-modal">
   <div class="barcode-modal-content">
      <span class="barcode-close" onclick="closeBarcodeScanner()">&times;</span>
      <h3>Scan Product Barcode</h3>
      <div id="scanner-container"></div>
      <div class="scanner-controls">
         <button type="button" class="btn" onclick="closeBarcodeScanner()">Cancel</button>
      </div>
   </div>
</div>

<style>
.barcode-input-group {
   display: flex;
   align-items: center;
   gap: 0.5rem;
}

.form-buttons {
   display: flex;
   gap: 1rem;
   align-items: center;
   justify-content: flex-start;
}

.barcode-btn {
   background: var(--green);
   color: var(--white);
   border: none;
   padding: 1.2rem 2rem;
   border-radius: 0.5rem;
   cursor: pointer;
   font-size: 1.7rem;
   transition: all 0.3s ease;
   display: flex;
   align-items: center;
   gap: 0.5rem;
   height: 5.5rem;
}

.barcode-btn:hover {
   background: var(--black);
   transform: scale(1.05);
}

.barcode-btn:active {
   background: var(--black);
   transform: scale(0.98);
}

.barcode-modal {
   display: none;
   position: fixed;
   z-index: 1000;
   left: 0;
   top: 0;
   width: 100%;
   height: 100%;
   background-color: rgba(0,0,0,0.8);
}

.barcode-modal-content {
   background-color: var(--white);
   margin: 5% auto;
   padding: 2rem;
   border-radius: 1rem;
   width: 80%;
   max-width: 60rem;
   text-align: center;
}

.barcode-close {
   color: var(--light-color);
   float: right;
   font-size: 2.8rem;
   font-weight: bold;
   cursor: pointer;
}

.barcode-close:hover {
   color: var(--red);
}

#scanner-container {
   margin: 2rem 0;
   border: 2px dashed var(--border);
   border-radius: 1rem;
   min-height: 30rem;
   display: flex;
   align-items: center;
   justify-content: center;
}

.scanner-controls {
   margin-top: 2rem;
}
</style>

<script>
let scanner = null;

function startBarcodeScanner() {
   // Check if HTTPS is required for camera access
   if (location.protocol !== 'https:' && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
      alert('⚠️ Camera access requires HTTPS on mobile devices.\n\nPlease:\n1. Use HTTPS instead of HTTP\n2. Or access via localhost on desktop\n3. Or manually enter barcode number');
      
      // Fallback: Manual barcode entry
      const barcode = prompt('Enter barcode manually:');
      if (barcode) {
         fetchProductByBarcode(barcode);
      }
      return;
   }
   
   document.getElementById('barcodeModal').style.display = 'block';
   
   Quagga.init({
      inputStream: {
         name: "Live",
         type: "LiveStream",
         target: document.querySelector('#scanner-container'),
         constraints: {
            width: 480,
            height: 320,
            facingMode: "environment"
         }
      },
      decoder: {
         readers: [
            "code_128_reader",
            "ean_reader",
            "ean_8_reader",
            "code_39_reader",
            "code_39_vin_reader",
            "codabar_reader",
            "upc_reader",
            "upc_e_reader"
         ]
      }
   }, function(err) {
      if (err) {
         console.log(err);
         closeBarcodeScanner();
         
         // Fallback: Manual barcode entry
         alert('📷 Camera Error: ' + err.message + '\n\nFalling back to manual entry...');
         const barcode = prompt('Enter barcode manually:');
         if (barcode) {
            fetchProductByBarcode(barcode);
         }
         return;
      }
      Quagga.start();
   });

   Quagga.onDetected(function(data) {
      const barcode = data.codeResult.code;
      fetchProductByBarcode(barcode);
      closeBarcodeScanner();
   });
}

function closeBarcodeScanner() {
   document.getElementById('barcodeModal').style.display = 'none';
   if (Quagga) {
      Quagga.stop();
   }
}

function fetchProductByBarcode(barcode) {
   // Show loading message
   const loadingMsg = document.createElement('div');
   loadingMsg.innerHTML = '<p>🔍 Fetching product data...</p>';
   loadingMsg.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);background:white;padding:2rem;border-radius:1rem;box-shadow:0 0 20px rgba(0,0,0,0.3);z-index:9999;';
   document.body.appendChild(loadingMsg);
   
   // Call API for automatic product addition
   fetch('barcode_api.php', {
      method: 'POST',
      headers: {
         'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: 'barcode=' + encodeURIComponent(barcode)
   })
   .then(response => response.json())
   .then(data => {
      document.body.removeChild(loadingMsg);
      
      if(data.success) {
         alert('✅ Product Added Successfully!\n\n' +
               'Name: ' + data.product.name + '\n' +
               'Category: ' + data.product.category + '\n' +
               'Price: रु' + data.product.price + '\n' +
               'Source: ' + data.product.source + '\n\n' +
               'Product is now available on your website!');
         
         // Refresh page to show new product
         window.location.reload();
      } else {
         alert('❌ Error: ' + data.message + '\n\nPlease add product details manually.');
         // Fill form for manual entry
         document.getElementById('productName').value = 'Product-' + barcode;
      }
   })
   .catch(error => {
      document.body.removeChild(loadingMsg);
      alert('❌ Network Error: ' + error.message + '\n\nPlease check your internet connection.');
      document.getElementById('productName').value = 'Product-' + barcode;
   });
}

// Close modal when clicking outside
window.onclick = function(event) {
   const modal = document.getElementById('barcodeModal');
   if (event.target == modal) {
      closeBarcodeScanner();
   }
}
</script>

<script src="js/script.js"></script>

</body>
</html>