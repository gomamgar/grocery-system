<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
   header('location:login.php');
}

if(isset($_POST['add_deal'])){
   $title = filter_var($_POST['title'], FILTER_SANITIZE_STRING);
   $description = filter_var($_POST['description'], FILTER_SANITIZE_STRING);
   $discount = filter_var($_POST['discount'], FILTER_SANITIZE_STRING);
   $start_date = filter_var($_POST['start_date'], FILTER_SANITIZE_STRING);
   $end_date = filter_var($_POST['end_date'], FILTER_SANITIZE_STRING);
   $deal_type = filter_var($_POST['deal_type'], FILTER_SANITIZE_STRING);
   $product_id = $_POST['product_id'] ? filter_var($_POST['product_id'], FILTER_SANITIZE_STRING) : NULL;

   $insert_deal = $conn->prepare("INSERT INTO `deals`(title, description, discount_percentage, start_date, end_date, deal_type, product_id) VALUES(?,?,?,?,?,?,?)");
   $insert_deal->execute([$title, $description, $discount, $start_date, $end_date, $deal_type, $product_id]);
   $message[] = 'Deal added successfully!';
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   $delete_deal = $conn->prepare("DELETE FROM `deals` WHERE id = ?");
   $delete_deal->execute([$delete_id]);
   header('location:admin_deals.php');
}

if(isset($_POST['toggle_status'])){
   $deal_id = $_POST['deal_id'];
   $new_status = $_POST['current_status'] == '1' ? '0' : '1';
   $update_status = $conn->prepare("UPDATE `deals` SET is_active = ? WHERE id = ?");
   $update_status->execute([$new_status, $deal_id]);
   header('location:admin_deals.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Deals - MeroKirana Admin</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/admin_style.css">
   <link rel="stylesheet" href="css/admin_modern.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="add-products">
   <h1 class="title"><i class="fas fa-fire"></i> Add New Deal</h1>
   
   <form action="" method="POST">
      <div class="flex">
         <div class="inputBox">
            <input type="text" name="title" class="box" required placeholder="Deal title">
            <select name="deal_type" class="box" required>
               <option value="flash">Flash Sale</option>
               <option value="bulk">Bulk Offer</option>
               <option value="special">Special Deal</option>
            </select>
         </div>
         <div class="inputBox">
            <input type="number" min="1" max="90" name="discount" class="box" required placeholder="Discount %">
            <input type="date" name="start_date" class="box" required>
         </div>
         <div class="inputBox">
            <input type="date" name="end_date" class="box" required>
            <select name="product_id" class="box">
               <option value="">Select Product (Optional)</option>
               <?php
                  $select_products = $conn->prepare("SELECT * FROM `products`");
                  $select_products->execute();
                  while($product = $select_products->fetch(PDO::FETCH_ASSOC)){
               ?>
                  <option value="<?= $product['id']; ?>"><?= $product['name']; ?></option>
               <?php } ?>
            </select>
         </div>
      </div>
      <textarea name="description" class="box" required placeholder="Deal description" rows="3"></textarea>
      <input type="submit" class="btn" value="Add Deal" name="add_deal">
   </form>
</section>

<section class="show-products">
   <h1 class="title">Active Deals</h1>
   
   <div class="box-container">
   <?php
   $show_deals = $conn->prepare("SELECT * FROM `deals` ORDER BY created_at DESC");
   $show_deals->execute();
   if($show_deals->rowCount() > 0){
      while($deal = $show_deals->fetch(PDO::FETCH_ASSOC)){
   ?>
   <div class="box">
      <div class="deal-header">
         <span class="deal-type <?= $deal['deal_type']; ?>"><?= ucfirst($deal['deal_type']); ?></span>
         <span class="discount-percent"><?= $deal['discount_percentage']; ?>% OFF</span>
      </div>
      
      <h3><?= $deal['title']; ?></h3>
      <p><?= $deal['description']; ?></p>
      
      <div class="deal-dates">
         <small><i class="fas fa-calendar"></i> <?= date('M d', strtotime($deal['start_date'])); ?> - <?= date('M d, Y', strtotime($deal['end_date'])); ?></small>
      </div>
      
      <div class="deal-status">
         <span class="status <?= $deal['is_active'] ? 'active' : 'inactive'; ?>">
            <?= $deal['is_active'] ? 'Active' : 'Inactive'; ?>
         </span>
      </div>
      
      <div class="flex-btn">
         <form action="" method="POST" style="display: inline;">
            <input type="hidden" name="deal_id" value="<?= $deal['id']; ?>">
            <input type="hidden" name="current_status" value="<?= $deal['is_active']; ?>">
            <input type="submit" name="toggle_status" value="<?= $deal['is_active'] ? 'Deactivate' : 'Activate'; ?>" class="option-btn">
         </form>
         <a href="admin_deals.php?delete=<?= $deal['id']; ?>" class="delete-btn" onclick="return confirm('Delete this deal?');">Delete</a>
      </div>
   </div>
   <?php
      }
   }else{
      echo '<p class="empty">No deals added yet!</p>';
   }
   ?>
   </div>
</section>

<style>
.deal-header {
   display: flex;
   justify-content: space-between;
   margin-bottom: 1rem;
}

.deal-type {
   padding: 0.5rem 1rem;
   border-radius: 2rem;
   font-size: 1.2rem;
   font-weight: bold;
   text-transform: uppercase;
}

.deal-type.flash { background: var(--red); color: var(--white); }
.deal-type.bulk { background: var(--green); color: var(--white); }
.deal-type.special { background: var(--orange); color: var(--white); }

.discount-percent {
   background: var(--black);
   color: var(--white);
   padding: 0.5rem 1rem;
   border-radius: 2rem;
   font-weight: bold;
}

.deal-dates {
   margin: 1rem 0;
   color: var(--light-color);
}

.deal-status .status {
   padding: 0.5rem 1rem;
   border-radius: 0.5rem;
   font-weight: bold;
}

.status.active { background: var(--green); color: var(--white); }
.status.inactive { background: var(--light-color); color: var(--white); }
</style>

<script src="js/script.js"></script>
</body>
</html>