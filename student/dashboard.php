<?php
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$page_title = "Student Dashboard";
$flash = '';

if (isset($_GET['booked'])) {
    $flash = '<div class="alert alert-success">Booking submitted successfully! Complete payment in GHS below to secure approval.</div>';
}

// Handle Booking Cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking_id'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $bid = (int)$_POST['cancel_booking_id'];
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND user_id = ? AND status = 'Pending'");
        $stmt->execute([$bid, $user_id]);
        if ($stmt->rowCount() > 0) {
            add_notification($pdo, $user_id, "Booking Cancelled", "Booking #$bid was cancelled upon your request.");
            $flash = '<div class="alert alert-info">Booking #' . $bid . ' has been cancelled.</div>';
        }
    }
}

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    if (verify_csrf($_POST['csrf_token'] ?? '')) {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $university = trim($_POST['university'] ?? '');
        $student_id_number = trim($_POST['student_id_number'] ?? '');

        if ($name !== '') {
            $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, university = ?, student_id_number = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $university, $student_id_number, $user_id]);
            $_SESSION['name'] = $name;
            $flash = '<div class="alert alert-success">Profile updated successfully!</div>';
        }
    }
}

// Mark Notifications Read
if (isset($_GET['mark_read'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$user_id]);
    header("Location: dashboard.php");
    exit();
}

// Fetch Student Profile
$stmtUser = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmtUser->execute([$user_id]);
$student = $stmtUser->fetch();

// Fetch Bookings & Payment Details
$stmtBookings = $pdo->prepare("
    SELECT b.*, COALESCE(r.room_number, 'N/A') AS room_number, COALESCE(r.room_type, '') AS room_type,
           COALESCE(r.price, 0) AS price, COALESCE(r.billing_period, 'Per Academic Year') AS billing_period,
           COALESCE(h.name, r.hostel_name, 'Hostel') AS hostel_title, h.city,
           p.payment_reference, p.status AS payment_status
    FROM bookings b
    LEFT JOIN rooms r ON b.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    LEFT JOIN payments p ON p.booking_id = b.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC, b.id DESC
");
$stmtBookings->execute([$user_id]);
$bookings = $stmtBookings->fetchAll();

// Fetch Notifications
$stmtNotifs = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 8");
$stmtNotifs->execute([$user_id]);
$notifications = $stmtNotifs->fetchAll();

// Fetch Payment History
$stmtPayments = $pdo->prepare("
    SELECT p.*, r.room_number, COALESCE(h.name, r.hostel_name) AS hostel_title
    FROM payments p
    JOIN bookings b ON p.booking_id = b.id
    JOIN rooms r ON b.room_id = r.id
    LEFT JOIN hostels h ON r.hostel_id = h.id
    WHERE b.user_id = ?
    ORDER BY p.paid_at DESC
");
$stmtPayments->execute([$user_id]);
$payments = $stmtPayments->fetchAll();

include '../includes/header.php';
?>

<div class="container py-5">
    <?= $flash ?>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold text-primary-brand mb-0">Welcome, <?= htmlspecialchars($student['name']) ?></h2>
            <p class="text-muted small mb-0"><?= htmlspecialchars($student['university'] ?? 'Student') ?> &bull; ID: <?= htmlspecialchars($student['student_id_number'] ?? 'N/A') ?></p>
        </div>
        <a href="../hostels.php" class="btn btn-brand rounded-pill px-4 mt-3 mt-md-0 fw-semibold">
            <i class="bi bi-plus-circle me-1"></i> Book New Hostel Room
        </a>
    </div>

    <!-- Overview Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-muted">Total Bookings</small>
                <h3 class="fw-bold text-primary-brand mb-0"><?= count($bookings) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-muted">Approved Rooms</small>
                <h3 class="fw-bold text-success mb-0"><?= count(array_filter($bookings, fn($b) => $b['status'] === 'Approved')) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-muted">Pending / Paid</small>
                <h3 class="fw-bold text-warning mb-0"><?= count(array_filter($bookings, fn($b) => in_array($b['status'], ['Pending', 'Paid']))) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card p-3">
                <small class="text-muted">Unread Notifications</small>
                <h3 class="fw-bold text-accent mb-0"><?= $unread_count ?></h3>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-pills mb-4 gap-2" id="studentTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-bookings">My Bookings & Status</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-payments">Payment History</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-notifications">Notifications (<?= count($notifications) ?>)</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-profile">Profile Settings</button></li>
    </ul>

    <div class="tab-content">
        <!-- Tab 1: My Bookings -->
        <div class="tab-pane fade show active" id="tab-bookings">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-primary-brand mb-3">My Reservations & Booking Status</h5>
                <?php if (empty($bookings)): ?>
                    <p class="text-muted mb-0">You have not made any hostel reservations yet. <a href="../hostels.php">Browse hostels</a>.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Ref</th>
                                    <th>Hostel & Room</th>
                                    <th>Check-In</th>
                                    <th>Amount (GHS)</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td class="fw-bold">#<?= $b['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($b['hostel_title']) ?></strong><br>
                                        <small class="text-muted">Room <?= htmlspecialchars($b['room_number']) ?> (<?= htmlspecialchars($b['room_type']) ?>)</small>
                                    </td>
                                    <td><?= htmlspecialchars($b['check_in_date'] ?? 'N/A') ?></td>
                                    <td class="fw-bold">GHS <?= number_format($b['price'], 2) ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = match($b['status']) {
                                            'Approved' => 'bg-success',
                                            'Paid' => 'bg-info text-dark',
                                            'Rejected' => 'bg-danger',
                                            'Cancelled' => 'bg-secondary',
                                            default => 'bg-warning text-dark'
                                        };
                                        ?>
                                        <span class="badge <?= $badgeClass ?> rounded-pill px-3"><?= htmlspecialchars($b['status']) ?></span>
                                    </td>
                                    <td>
                                        <?php if ($b['status'] === 'Pending'): ?>
                                            <a href="paystack_init.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-success fw-semibold">
                                                <i class="bi bi-credit-card me-1"></i> Pay (GHS)
                                            </a>
                                            <form method="POST" class="d-inline" onsubmit="return confirm('Cancel this pending booking?');">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                                <input type="hidden" name="cancel_booking_id" value="<?= $b['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                            </form>
                                        <?php elseif ($b['status'] === 'Approved'): ?>
                                            <span class="text-success small fw-bold"><i class="bi bi-check-circle-fill"></i> Confirmed</span>
                                        <?php else: ?>
                                            <span class="text-muted small"><?= htmlspecialchars($b['payment_reference'] ?? '-') ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab 2: Payment History -->
        <div class="tab-pane fade" id="tab-payments">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-primary-brand mb-3">Paystack Transaction History (GHS)</h5>
                <?php if (empty($payments)): ?>
                    <p class="text-muted mb-0">No payment transactions recorded yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Reference</th>
                                    <th>Hostel / Room</th>
                                    <th>Amount</th>
                                    <th>Gateway</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payments as $p): ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($p['payment_reference']) ?></code></td>
                                    <td><?= htmlspecialchars($p['hostel_title']) ?> (<?= htmlspecialchars($p['room_number']) ?>)</td>
                                    <td class="fw-bold">GHS <?= number_format($p['amount'], 2) ?></td>
                                    <td><?= htmlspecialchars($p['gateway']) ?></td>
                                    <td><span class="badge bg-<?= $p['status'] === 'Success' ? 'success' : 'warning' ?>"><?= htmlspecialchars($p['status']) ?></span></td>
                                    <td class="small text-muted"><?= date('M d, Y H:i', strtotime($p['paid_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab 3: Notifications -->
        <div class="tab-pane fade" id="tab-notifications">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-primary-brand mb-0">Notifications</h5>
                    <a href="?mark_read=1" class="btn btn-sm btn-outline-secondary">Mark All Read</a>
                </div>
                <?php if (empty($notifications)): ?>
                    <p class="text-muted mb-0">No notifications yet.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($notifications as $n): ?>
                        <div class="list-group-item px-0 <?= $n['is_read'] ? '' : 'bg-light rounded px-3' ?>">
                            <div class="d-flex justify-content-between">
                                <strong class="small text-primary-brand"><?= htmlspecialchars($n['title']) ?></strong>
                                <small class="text-muted"><?= date('M d, H:i', strtotime($n['created_at'])) ?></small>
                            </div>
                            <p class="small text-muted mb-0"><?= htmlspecialchars($n['message']) ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tab 4: Profile Management -->
        <div class="tab-pane fade" id="tab-profile">
            <div class="card border-0 shadow-sm rounded-4 p-4" style="max-width: 650px;">
                <h5 class="fw-bold text-primary-brand mb-3">Manage Student Profile</h5>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($student['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email (Read-only)</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($student['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">University</label>
                        <input type="text" name="university" class="form-control" value="<?= htmlspecialchars($student['university'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Student ID Number</label>
                        <input type="text" name="student_id_number" class="form-control" value="<?= htmlspecialchars($student['student_id_number'] ?? '') ?>">
                    </div>
                    <button type="submit" name="update_profile" class="btn btn-brand fw-semibold">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
