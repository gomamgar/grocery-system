<?php
// Simple Barcode Generator Class
class BarcodeGenerator {
    
    // Generate barcode for product
    public static function generateProductBarcode($product_id) {
        // Create unique barcode: 6thpp + padded product ID
        return '6thpp' . str_pad($product_id, 8, '0', STR_PAD_LEFT);
    }
    
    // Generate SVG barcode image
    public static function generateBarcodeSVG($barcode_text, $width = 200, $height = 50) {
        $bars = self::getBarsFromText($barcode_text);
        $bar_width = $width / strlen($bars);
        
        $svg = '<svg width="' . $width . '" height="' . ($height + 20) . '" xmlns="http://www.w3.org/2000/svg">';
        
        // Draw bars
        $x = 0;
        for ($i = 0; $i < strlen($bars); $i++) {
            if ($bars[$i] == '1') {
                $svg .= '<rect x="' . $x . '" y="0" width="' . $bar_width . '" height="' . $height . '" fill="black"/>';
            }
            $x += $bar_width;
        }
        
        // Add text below barcode
        $svg .= '<text x="' . ($width/2) . '" y="' . ($height + 15) . '" text-anchor="middle" font-family="Arial" font-size="12">' . $barcode_text . '</text>';
        $svg .= '</svg>';
        
        return $svg;
    }
    
    // Simple pattern generation for barcode
    private static function getBarsFromText($text) {
        $bars = '';
        
        // Start pattern
        $bars .= '11010010000';
        
        // Convert each character to bars
        foreach (str_split($text) as $char) {
            $bars .= self::getCharPattern($char);
        }
        
        // End pattern
        $bars .= '1100011101011';
        
        return $bars;
    }
    
    // Get bar pattern for character
    private static function getCharPattern($char) {
        $patterns = [
            '0' => '11011001100',
            '1' => '11001101100',
            '2' => '11001100110',
            '3' => '10010011000',
            '4' => '10010001100',
            '5' => '10001001100',
            '6' => '10011001000',
            '7' => '10011000100',
            '8' => '10001100100',
            '9' => '11001001000',
            'A' => '11001000100',
            'B' => '11000100100',
            'C' => '10110011100',
            'D' => '10011011100',
            'E' => '10011001110',
            'F' => '10111001000',
            'G' => '10011101000',
            'H' => '10011100100',
            'I' => '11001110010',
            'J' => '11001011100',
            'K' => '11001001110',
            'L' => '11011100100',
            'M' => '11001110100',
            'N' => '11101101110',
            'O' => '11101001100',
            'P' => '11100101100',
            'Q' => '11100100110',
            'R' => '11101100100',
            'S' => '11100110100',
            'T' => '11100110010',
            'U' => '11011011000',
            'V' => '11011000110',
            'W' => '11000110110',
            'X' => '10100011000',
            'Y' => '10001011000',
            'Z' => '10001000110'
        ];
        
        return $patterns[strtoupper($char)] ?? '11001001000'; // Default pattern
    }
}
?>