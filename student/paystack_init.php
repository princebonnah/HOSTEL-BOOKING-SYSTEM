<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$booking_id = (int)($_GET['booking_id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT b.*, r.room_number, r.price, COALESCE(h.name, r.hostel_name) AS hostel_title, u.email
    FROM bookings b
    JOIN rooms r ON b.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    JOIN users u ON b.user_id = u.id
    WHERE b.id = ? AND b.user_id = ? AND b.status = 'Pending'
");
$stmt->execute([$booking_id, $user_id]);
$booking = $stmt->fetch();

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}

$reference = 'HH_GHS_' . strtoupper(bin2hex(random_bytes(6)));
$amount_pesewas = (int)round($booking['price'] * 100);

// Create Pending Payment Record prior to gateway redirect
$stmtPay = $pdo->prepare("INSERT INTO payments (booking_id, user_id, amount, currency, payment_reference, gateway, status) VALUES (?, ?, ?, 'GHS', ?, 'Paystack', 'Pending')");
$stmtPay->execute([$booking_id, $user_id, $booking['price'], $reference]);

// If real Paystack Secret Key is configured, initialize via Paystack REST API
$paystack_configured = (strpos(PAYSTACK_SECRET_KEY, 'sk_test_') === 0 && PAYSTACK_SECRET_KEY !== 'sk_test_replace_with_your_paystack_secret_key');

if ($paystack_configured) {
    $callback_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . BASE_URL . "/student/paystack_verify.php?reference=" . urlencode($reference);
    $fields = [
        'email' => $booking['email'],
        'amount' => $amount_pesewas,
        'currency' => 'GHS',
        'reference' => $reference,
        'callback_url' => $callback_url
    ];

    $ch = curl_init('https://api.paystack.co/transaction/initialize');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    if (!empty($result['status']) && !empty($result['data']['authorization_url'])) {
        header("Location: " . $result['data']['authorization_url']);
        exit();
    }
}

$page_title = "Paystack Checkout (GHS)";
include '../includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
                <div class="bg-primary-brand text-white p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0">Paystack Checkout</h5>
                        <small class="text-white-50">Ghana Cedis (GHS) Payment</small>
                    </div>
                    <span class="badge bg-warning text-dark">TEST SANDBOX</span>
                </div>
                <div class="card-body p-4">
                    <p class="small text-muted mb-1">Hostel Accommodation</p>
                    <h5 class="fw-bold"><?= htmlspecialchars($booking['hostel_title']) ?> &mdash; Room <?= htmlspecialchars($booking['room_number']) ?></h5>
                    <div class="p-3 bg-light rounded-3 my-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Transaction Ref:</span>
                            <code><?= htmlspecialchars($reference) ?></code>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5 text-primary-brand">
                            <span>Total Payable:</span>
                            <span>GHS <?= number_format($booking['price'], 2) ?></span>
                        </div>
                    </div>
                    <p class="small text-muted">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Server-side verification is enforced before updating your booking status.
                    </p>
                    <a href="paystack_verify.php?reference=<?= urlencode($reference) ?>&sandbox_simulate=1" class="btn btn-success w-100 btn-lg fw-bold mb-2">
                        Complete Verified Test Payment
                    </a>
                    <a href="dashboard.php" class="btn btn-outline-secondary w-100">Return to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
