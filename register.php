<?php
require_once 'config/database.php';
$page_title = "Create Account";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $university = trim($_POST['university'] ?? '');
    $student_id_number = trim($_POST['student_id_number'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        $error = "Full name, email, and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, university, student_id_number, role) VALUES (?, ?, ?, ?, ?, ?, 'student')");
            if ($stmt->execute([$name, $email, $hashed, $phone, $university, $student_id_number])) {
                $success = "Account created successfully! You can now log in.";
            } else {
                $error = "Unable to register at this moment.";
            }
        }
    }
}

include 'includes/header.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6" data-aos="fade-up">
            <div class="card border-0 shadow rounded-4 p-4">
                <div class="text-center mb-4">
                    <span class="brand-icon mb-2"><i class="bi bi-person-plus-fill"></i></span>
                    <h3 class="fw-bold text-primary-brand">Create Student Account</h3>
                    <p class="text-muted small">Join HostelHub Ghana to reserve verified campus accommodation</p>
                </div>
                <?php if ($error): ?>
                    <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success small"><?= htmlspecialchars($success) ?> <a href="login.php" class="fw-bold">Log in now</a></div>
                <?php endif; ?>
                <form method="POST" data-loading="true">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="+233 54 000 0000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">University</label>
                            <select name="university" class="form-select">
                                <option value="KNUST">KNUST</option>
                                <option value="AAMUSTED">AAMUSTED</option>
                                <option value="University of Ghana">University of Ghana</option>
                                <option value="UCC">University of Cape Coast</option>
                                <option value="UENR">UENR</option>
                                <option value="UMaT">UMaT</option>
                                <option value="KTU">Koforidua Technical Univ.</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Student Index / ID Number</label>
                            <input type="text" name="student_id_number" class="form-control" placeholder="e.g. 20894512">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Password (min 6 chars)</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-brand w-100 fw-bold py-2 mt-4">Register Account</button>
                </form>
                <p class="text-center small mt-3 mb-0">Already registered? <a href="login.php" class="text-accent fw-bold">Log In</a></p>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
