<?php
// Credit Card Payment Configuration
define('CC_SUCCESS_URL', 'http://localhost/6thpp/creditcard_success.php');
define('CC_FAILURE_URL', 'http://localhost/6thpp/creditcard_failure.php');
define('CC_MOCK_URL', 'http://localhost/6thpp/creditcard_mock.php'); // For testing

function generateCreditCardForm($amount, $order_id) {
    $form = '
    <form action="' . CC_MOCK_URL . '" method="POST" id="creditCardForm">
        <input type="hidden" name="amount" value="' . $amount . '">
        <input type="hidden" name="order_id" value="' . $order_id . '">
        <input type="hidden" name="success_url" value="' . CC_SUCCESS_URL . '">
        <input type="hidden" name="failure_url" value="' . CC_FAILURE_URL . '">
        <input type="submit" value="Pay with Credit Card" class="btn creditcard-btn">
    </form>';
    
    return $form;
}
?>