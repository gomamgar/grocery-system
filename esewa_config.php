<?php
// eSewa Payment Gateway Configuration
define('ESEWA_PRODUCT_CODE', 'EPAYTEST'); // Use your actual product code
define('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'); // eSewa test secret key
define('ESEWA_SUCCESS_URL', 'http://localhost/6thpp/esewa_success.php');
define('ESEWA_FAILURE_URL', 'http://localhost/6thpp/esewa_failure.php');
define('ESEWA_SERVICE_URL', 'https://rc-epay.esewa.com.np/api/epay/main/v2/form');

function generateEsewaForm($amount, $order_id, $user_id) {
    // Generate unique transaction UUID
    $transaction_uuid = $order_id . '_' . time() . '_' . rand(1000, 9999);
    $product_code = ESEWA_PRODUCT_CODE;
    $total_amount = (string)$amount;
    
    // Create signature exactly as backend
    $signed_field_names = 'total_amount,transaction_uuid,product_code';
    $signature_payload = "total_amount={$total_amount},transaction_uuid={$transaction_uuid},product_code={$product_code}";
    $signature = base64_encode(hash_hmac('sha256', $signature_payload, ESEWA_SECRET_KEY, true));
    
    $form = '<form action="' . ESEWA_SERVICE_URL . '" method="POST" id="esewaForm">
        <input value="' . $amount . '" name="amount" type="hidden">
        <input value="0" name="tax_amount" type="hidden">
        <input value="' . $total_amount . '" name="total_amount" type="hidden">
        <input value="' . $transaction_uuid . '" name="transaction_uuid" type="hidden">
        <input value="' . $product_code . '" name="product_code" type="hidden">
        <input value="0" name="product_service_charge" type="hidden">
        <input value="0" name="product_delivery_charge" type="hidden">
        <input value="' . ESEWA_SUCCESS_URL . '?orderId=' . $order_id . '&userId=' . $user_id . '" name="success_url" type="hidden">
        <input value="' . ESEWA_FAILURE_URL . '?orderId=' . $order_id . '" name="failure_url" type="hidden">
        <input value="' . $signed_field_names . '" name="signed_field_names" type="hidden">
        <input value="' . $signature . '" name="signature" type="hidden">
        <input value="Pay with eSewa" type="submit" class="btn esewa-btn">
    </form>';
    
    return $form;
}
?>