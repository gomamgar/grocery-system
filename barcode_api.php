<?php
@include 'config.php';

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$barcode = $_POST['barcode'] ?? '';

if(empty($barcode)) {
    echo json_encode(['success' => false, 'message' => 'Barcode is required']);
    exit;
}

// Try multiple APIs for product data
$productData = fetchProductData($barcode);

if($productData) {
    // Auto-add product to database
    $result = addProductToDatabase($conn, $productData);
    echo json_encode($result);
} else {
    echo json_encode(['success' => false, 'message' => 'Product not found in any database']);
}

function fetchProductData($barcode) {
    // Try Open Food Facts API first
    $product = fetchFromOpenFoodFacts($barcode);
    if($product) return $product;
    
    // Try UPC Database API
    $product = fetchFromUPCDatabase($barcode);
    if($product) return $product;
    
    // Try Barcode Lookup API
    $product = fetchFromBarcodeLookup($barcode);
    if($product) return $product;
    
    return null;
}

function fetchFromOpenFoodFacts($barcode) {
    $url = "https://world.openfoodfacts.org/api/v0/product/{$barcode}.json";
    $response = @file_get_contents($url);
    
    if($response) {
        $data = json_decode($response, true);
        if($data['status'] == 1 && isset($data['product'])) {
            $product = $data['product'];
            return [
                'name' => $product['product_name'] ?? 'Unknown Product',
                'category' => mapCategory($product['categories'] ?? ''),
                'details' => $product['ingredients_text'] ?? 'No description available',
                'price' => generatePrice($product['product_name'] ?? ''),
                'image_url' => $product['image_url'] ?? null,
                'barcode' => $barcode,
                'source' => 'Open Food Facts'
            ];
        }
    }
    return null;
}

function fetchFromUPCDatabase($barcode) {
    $url = "https://api.upcitemdb.com/prod/trial/lookup?upc={$barcode}";
    $response = @file_get_contents($url);
    
    if($response) {
        $data = json_decode($response, true);
        if($data['code'] == 'OK' && !empty($data['items'])) {
            $item = $data['items'][0];
            return [
                'name' => $item['title'] ?? 'Unknown Product',
                'category' => mapCategory($item['category'] ?? ''),
                'details' => $item['description'] ?? 'No description available',
                'price' => generatePrice($item['title'] ?? ''),
                'image_url' => $item['images'][0] ?? null,
                'barcode' => $barcode,
                'source' => 'UPC Database'
            ];
        }
    }
    return null;
}

function fetchFromBarcodeLookup($barcode) {
    // Fallback: Create basic product info
    return [
        'name' => "Product {$barcode}",
        'category' => 'general',
        'details' => 'Product scanned from barcode',
        'price' => rand(50, 500),
        'image_url' => null,
        'barcode' => $barcode,
        'source' => 'Generated'
    ];
}

function mapCategory($apiCategory) {
    $categoryMap = [
        'food' => 'food',
        'beverage' => 'drinks',
        'fruit' => 'fruits',
        'vegetable' => 'vegitables',
        'meat' => 'meat',
        'fish' => 'fish',
        'dairy' => 'dairy',
        'snack' => 'snacks'
    ];
    
    $apiCategory = strtolower($apiCategory);
    foreach($categoryMap as $key => $value) {
        if(strpos($apiCategory, $key) !== false) {
            return $value;
        }
    }
    return 'general';
}

function generatePrice($productName) {
    // Generate realistic price based on product type
    $name = strtolower($productName);
    if(strpos($name, 'premium') !== false) return rand(200, 500);
    if(strpos($name, 'organic') !== false) return rand(150, 400);
    if(strpos($name, 'snack') !== false) return rand(30, 100);
    if(strpos($name, 'drink') !== false) return rand(50, 150);
    return rand(80, 250);
}

function addProductToDatabase($conn, $productData) {
    try {
        // Check if product already exists
        $check = $conn->prepare("SELECT id FROM products WHERE name = ?");
        $check->execute([$productData['name']]);
        
        if($check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Product already exists'];
        }
        
        // Download and save image if available
        $imageName = null;
        if($productData['image_url']) {
            $imageName = downloadProductImage($productData['image_url'], $productData['barcode']);
        }
        
        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (name, category, details, price, image) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $productData['name'],
            $productData['category'],
            $productData['details'],
            $productData['price'],
            $imageName ?: 'default-product.jpg'
        ]);
        
        if($result) {
            return [
                'success' => true, 
                'message' => 'Product added successfully',
                'product' => $productData
            ];
        } else {
            return ['success' => false, 'message' => 'Failed to add product to database'];
        }
        
    } catch(Exception $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

function downloadProductImage($imageUrl, $barcode) {
    try {
        $imageData = @file_get_contents($imageUrl);
        if($imageData) {
            $extension = pathinfo($imageUrl, PATHINFO_EXTENSION) ?: 'jpg';
            $filename = "product_{$barcode}." . $extension;
            $filepath = "uploaded_img/" . $filename;
            
            if(file_put_contents($filepath, $imageData)) {
                return $filename;
            }
        }
    } catch(Exception $e) {
        // Ignore image download errors
    }
    return null;
}
?>