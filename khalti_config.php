<?php
// Khalti Payment Gateway Configuration
define('KHALTI_PUBLIC_KEY', 'test_public_key_your_key_here'); // Replace with actual key
define('KHALTI_SECRET_KEY', 'test_secret_key_your_key_here'); // Replace with actual key
define('KHALTI_SUCCESS_URL', 'http://localhost/6thpp/khalti_success.php');
define('KHALTI_FAILURE_URL', 'http://localhost/6thpp/khalti_failure.php');
define('KHALTI_VERIFY_URL', 'https://khalti.com/api/v2/payment/verify/');
define('KHALTI_MOCK_URL', 'http://localhost/6thpp/khalti_mock.php'); // For testing

function generateKhaltiButton($amount, $order_id, $product_name) {
    $amount_paisa = $amount * 100; // Khalti uses paisa (1 rupee = 100 paisa)
    
    $button = '
    <button id="khalti-payment-button" class="btn khalti-btn">Pay with Khalti</button>
    <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>
    <script>
        var config = {
            "publicKey": "' . KHALTI_PUBLIC_KEY . '",
            "productIdentity": "' . $order_id . '",
            "productName": "' . $product_name . '",
            "productUrl": "' . KHALTI_SUCCESS_URL . '",
            "paymentPreference": ["KHALTI", "EBANKING", "MOBILE_BANKING", "CONNECT_IPS", "SCT"],
            "eventHandler": {
                onSuccess (payload) {
                    window.location.href = "' . KHALTI_SUCCESS_URL . '?token=" + payload.token + "&amount=" + payload.amount + "&oid=' . $order_id . '";
                },
                onError (error) {
                    window.location.href = "' . KHALTI_FAILURE_URL . '";
                },
                onClose () {
                    console.log("Widget is closing");
                }
            }
        };
        
        var checkout = new KhaltiCheckout(config);
        document.getElementById("khalti-payment-button").onclick = function () {
            checkout.show({amount: ' . $amount_paisa . '});
        }
    </script>';
    
    return $button;
}
?>