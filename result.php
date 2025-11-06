<?php
include 'esewadbconfig.php';

if (isset($_POST['submit'])) {
    // Fetch product details
    $product_id = $_POST['id'];
    $sql = "SELECT * FROM seminars WHERE id = '$product_id'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $invoice_no = $product_id . time();
        $title = $row['title'];
        $total = $row['price'];
        $created_at = date('Y-m-d H:i:s');
    } else {
        echo "Session not found!";
        exit();
    }

    // Signature generation
    $secret_key = "8gBm/:&EnhH.1/q"; // Secret Key from eSewa
    $signed_field_names = "total_amount,transaction_uuid,product_code";
    $message = "total_amount=$total,transaction_uuid=$invoice_no,product_code=EPAYTEST";
    $signature = hash_hmac('sha256', $message, $secret_key, true);
    $signature_base64 = base64_encode($signature);

    // Save transaction to the database
    $sql = "INSERT INTO transactions (product_id, invoice_no, total, status, created_at) 
            VALUES ('$product_id', '$invoice_no', '$total', 'pending', '$created_at')";
    if (!$conn->query($sql)) {
        die("Error: " . $conn->error);
    }
} else {
    echo "Invalid request!";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
</head>
<body>
    <section class="Transaction-details">
        <h2>Registration Summary</h2>
        <p><strong>Session Name:</strong> <?php echo $title; ?></p>
        <p><strong>Price:</strong> Rs. <?php echo $total; ?></p>
        <p><strong>Invoice No:</strong> <?php echo $invoice_no; ?></p>
    </section>
    <hr>
    <section class="payment-options">
        <h2>Payment Options</h2>
        <form action="https://rc-epay.esewa.com.np/api/epay/main/v2/form" method="POST">
            <input type="hidden" name="amount" value="<?php echo $total; ?>">
            <input type="hidden" name="tax_amount" value="0">
            <input type="hidden" name="total_amount" value="<?php echo $total; ?>">
            <input type="hidden" name="transaction_uuid" value="<?php echo $invoice_no; ?>">
            <input type="hidden" name="product_code" value="EPAYTEST">
            <input type="hidden" name="product_service_charge" value="0">
            <input type="hidden" name="product_delivery_charge" value="0">
            <input type="hidden" name="success_url" value="http://localhost/MLMS/new1/result.php">
            <input type="hidden" name="failure_url" value="http://localhost/MLMS/new1/result.php">
            <input type="hidden" name="signed_field_names" value="total_amount,transaction_uuid,product_code">
            <input type="hidden" name="signature" value="<?php echo $signature_base64; ?>">
            <button type="submit">Pay with eSewa</button>
        </form>
    </section>
</body>
</html>
