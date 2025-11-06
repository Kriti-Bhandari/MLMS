<?php
$response = $_POST; // eSewa will send data via POST

// Decode the response if it's in Base64 format
$decoded_response = base64_decode(file_get_contents('esewaindex.php'));
$data = json_decode($decoded_response, true);

// Verify the integrity of the response
$secret_key = "8gBm/:&EnhH.1/q";
$message = "transaction_code={$data['transaction_code']},status={$data['status']},total_amount={$data['total_amount']},transaction_uuid={$data['transaction_uuid']},product_code={$data['product_code']},signed_field_names={$data['signed_field_names']}";
$calculated_signature = base64_encode(hash_hmac('sha256', $message, $secret_key, true));

if ($calculated_signature === $data['signature'] && $data['status'] === 'COMPLETE') {
    echo "Payment Successful!";
    // Update transaction status in the database
    // Save $data['transaction_uuid'] and $data['transaction_code'] to the DB
} else {
    echo "Payment Verification Failed!";
}

