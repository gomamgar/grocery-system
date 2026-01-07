<?php
class ProductRecommendation {
    
    public static function getSimilarProducts($conn, $currentProductId, $limit = 4) {
        // Get current product details
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$currentProductId]);
        $currentProduct = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$currentProduct) return [];
        
        $recommendations = [];
        
        // 1. Same category products (highest priority)
        $categoryProducts = self::getProductsByCategory($conn, $currentProduct['category'], $currentProductId, 2);
        $recommendations = array_merge($recommendations, $categoryProducts);
        
        // 2. Similar price range products
        if (count($recommendations) < $limit) {
            $priceProducts = self::getProductsByPriceRange($conn, $currentProduct['price'], $currentProductId, $limit - count($recommendations));
            $recommendations = array_merge($recommendations, $priceProducts);
        }
        
        // 3. Similar name/keywords products
        if (count($recommendations) < $limit) {
            $nameProducts = self::getProductsByNameSimilarity($conn, $currentProduct['name'], $currentProductId, $limit - count($recommendations));
            $recommendations = array_merge($recommendations, $nameProducts);
        }
        
        // 4. Random popular products (fallback)
        if (count($recommendations) < $limit) {
            $randomProducts = self::getRandomProducts($conn, $currentProductId, $limit - count($recommendations));
            $recommendations = array_merge($recommendations, $randomProducts);
        }
        
        return array_slice($recommendations, 0, $limit);
    }
    
    private static function getProductsByCategory($conn, $category, $excludeId, $limit) {
        $sql = "SELECT * FROM products WHERE category = ? AND id != ? ORDER BY RAND() LIMIT " . intval($limit);
        $stmt = $conn->prepare($sql);
        $stmt->execute([$category, intval($excludeId)]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private static function getProductsByPriceRange($conn, $price, $excludeId, $limit) {
        $minPrice = $price * 0.7;
        $maxPrice = $price * 1.3;
        
        $sql = "SELECT * FROM products WHERE price BETWEEN ? AND ? AND id != ? ORDER BY ABS(price - ?) LIMIT " . intval($limit);
        $stmt = $conn->prepare($sql);
        $stmt->execute([$minPrice, $maxPrice, intval($excludeId), $price]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private static function getProductsByNameSimilarity($conn, $name, $excludeId, $limit) {
        $keywords = explode(' ', $name);
        $keyword = $keywords[0];
        
        $sql = "SELECT * FROM products WHERE name LIKE ? AND id != ? ORDER BY RAND() LIMIT " . intval($limit);
        $stmt = $conn->prepare($sql);
        $stmt->execute(["%$keyword%", intval($excludeId)]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private static function getRandomProducts($conn, $excludeId, $limit) {
        $sql = "SELECT * FROM products WHERE id != ? ORDER BY RAND() LIMIT " . intval($limit);
        $stmt = $conn->prepare($sql);
        $stmt->execute([intval($excludeId)]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>