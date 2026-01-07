<?php
@include 'config.php';

header('Content-Type: application/json');

if(isset($_POST['query'])) {
    $query = $_POST['query'];
    $query = filter_var($query, FILTER_SANITIZE_STRING);
    
    $stmt = $conn->prepare("SELECT id, name, image, price, category FROM products WHERE name LIKE ? LIMIT 10");
    $stmt->execute(['%' . $query . '%']);
    
    $products = [];
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $products[] = $row;
    }
    
    echo json_encode($products);
} else {
    echo json_encode([]);
}
?>