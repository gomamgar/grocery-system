<?php

@include 'config.php';

session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
   header('location:login.php');
};

if(isset($_POST['update_category'])){
   $update_id = $_POST['update_id'];
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $description = $_POST['description'];
   $description = filter_var($description, FILTER_SANITIZE_STRING);

   $update_name = $conn->prepare("UPDATE `categories` SET name = ?, description = ? WHERE id = ?");
   $update_name->execute([$name, $description, $update_id]);

   $old_image = $_POST['old_image'];
   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;

   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'image size is too large!';
      }else{
         $update_image = $conn->prepare("UPDATE `categories` SET image = ? WHERE id = ?");
         $update_image->execute([$image, $update_id]);
         move_uploaded_file($image_tmp_name, $image_folder);
         if($old_image != 'default-category.jpg'){
            unlink('uploaded_img/'.$old_image);
         }
         $message[] = 'category updated successfully!';
      }
   }else{
      $message[] = 'category updated successfully!';
   }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Category</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/admin_style.css">

</head>
<body>
   
<?php include 'admin_header.php'; ?>

<section class="update-product">

   <h1 class="title">Update Category</h1>

   <?php
      $update_id = $_GET['update'];
      $select_categories = $conn->prepare("SELECT * FROM `categories` WHERE id = ?");
      $select_categories->execute([$update_id]);
      if($select_categories->rowCount() > 0){
         while($fetch_categories = $select_categories->fetch(PDO::FETCH_ASSOC)){ 
   ?>
   <form action="" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="old_image" value="<?= $fetch_categories['image']; ?>">
      <input type="hidden" name="update_id" value="<?= $fetch_categories['id']; ?>">
      <img src="uploaded_img/<?= $fetch_categories['image']; ?>" alt="">
      <input type="text" name="name" required placeholder="enter category name" value="<?= $fetch_categories['name']; ?>" class="box">
      <textarea name="description" class="box" required placeholder="enter category description" cols="30" rows="10"><?= $fetch_categories['description']; ?></textarea>
      <input type="file" class="box" name="image" accept="image/jpg, image/jpeg, image/png">
      <div class="flex-btn">
         <input type="submit" name="update_category" class="btn" value="update category">
         <a href="admin_categories.php" class="option-btn">go back</a>
      </div>
   </form>
   <?php
         }
      }else{
         echo '<p class="empty">no categories found!</p>';
      }
   ?>

</section>

<script src="js/script.js"></script>

</body>
</html>