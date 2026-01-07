<?php
// Fuzzy Search Algorithm

class FuzzySearch {
    
    // Calculate Levenshtein distance between two strings
    public static function levenshteinDistance($str1, $str2) {
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        $matrix = array();
        
        for ($i = 0; $i <= $len1; $i++) {
            $matrix[$i][0] = $i;
        }
        
        for ($j = 0; $j <= $len2; $j++) {
            $matrix[0][$j] = $j;
        }
        
        for ($i = 1; $i <= $len1; $i++) {
            for ($j = 1; $j <= $len2; $j++) {
                $cost = ($str1[$i-1] == $str2[$j-1]) ? 0 : 1;
                $matrix[$i][$j] = min(
                    $matrix[$i-1][$j] + 1,
                    $matrix[$i][$j-1] + 1,
                    $matrix[$i-1][$j-1] + $cost
                );
            }
        }
        
        return $matrix[$len1][$len2];
    }
    
    // Calculate similarity percentage
    public static function similarity($str1, $str2) {
        $str1 = strtolower(trim($str1));
        $str2 = strtolower(trim($str2));
        
        if ($str1 === $str2) return 100;
        
        $maxLen = max(strlen($str1), strlen($str2));
        if ($maxLen == 0) return 100;
        
        $distance = self::levenshteinDistance($str1, $str2);
        return (1 - $distance / $maxLen) * 100;
    }
    
    // Search products with fuzzy matching
    public static function searchProducts($conn, $query, $threshold = 60) {
        $query = strtolower(trim($query));
        $results = array();
        
        // Get all products
        $select_products = $conn->prepare("SELECT * FROM `products`");
        $select_products->execute();
        
        while($product = $select_products->fetch(PDO::FETCH_ASSOC)) {
            $nameScore = self::similarity($query, $product['name']);
            $categoryScore = self::similarity($query, $product['category']);
            $detailsScore = self::similarity($query, $product['details']);
            
            // Check for partial matches
            $namePartial = (strpos(strtolower($product['name']), $query) !== false) ? 80 : 0;
            $categoryPartial = (strpos(strtolower($product['category']), $query) !== false) ? 70 : 0;
            $detailsPartial = (strpos(strtolower($product['details']), $query) !== false) ? 60 : 0;
            
            // Soundex matching for phonetic similarity
            $nameSoundex = (soundex($query) === soundex($product['name'])) ? 75 : 0;
            
            // Calculate final score
            $finalScore = max($nameScore, $categoryScore, $detailsScore, $namePartial, $categoryPartial, $detailsPartial, $nameSoundex);
            
            if ($finalScore >= $threshold) {
                $product['score'] = $finalScore;
                $results[] = $product;
            }
        }
        
        // Sort by score (highest first)
        usort($results, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        return $results;
    }
}
?>