<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$reference = trim($_GET['reference'] ?? '');
if ($reference === '') {
    die("Missing transaction reference.");
}

// Fetch Payment Record
$stmt = $pdo->prepare("SELECT * FROM payments WHERE payment_reference = ? AND user_id = ?");
$stmt->execute([$reference, $_SESSION['user_id']]);
$payment = $stmt->fetch();

if (!$payment) {
    die("Transaction reference not found.");
}

$verified = false;
$paystack_configured = (strpos(PAYSTACK_SECRET_KEY, 'sk_test_') === 0 && PAYSTACK_SECRET_KEY !== 'sk_test_replace_with_your_paystack_secret_key');

if ($paystack_configured) {
    // Real Server-Side Paystack API Verification
    $ch = curl_init("https://api.paystack.co/transaction/verify/" . rawurlencode($reference));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
        "Cache-Control: no-cache"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    if (!empty($result['status']) && ($result['data']['status'] ?? '') === 'success') {
        $verified = true;
    }
} elseif (isset($_GET['sandbox_simulate']) && $_GET['sandbox_simulate'] === '1') {
    // Explicit Sandbox Test Verification when API keys are in local placeholder mode
    $verified = true;
}

if ($verified) {
    $pdo->beginTransaction();
    $updPay = $pdo->prepare("UPDATE payments SET status = 'Success', verified_at = NOW() WHERE id = ?");
    $updPay->execute([$payment['id']]);

    $updBook = $pdo->prepare("UPDATE bookings SET status = 'Paid' WHERE id = ?");
    $updBook->execute([$payment['booking_id']]);

    add_notification(
        $pdo,
        $_SESSION['user_id'],
        "Payment Verified (GHS " . number_format($payment['amount'], 2) . ")",
        "Your Paystack payment ($reference) has been verified. Awaiting final Hall Officer approval."
    );
    $pdo->commit();
} else {
    $updPay = $pdo->prepare("UPDATE payments SET status = 'Failed' WHERE id = ?");
    $updPay->execute([$payment['id']]);
}

header("Location: dashboard.php");
exit();
?>
