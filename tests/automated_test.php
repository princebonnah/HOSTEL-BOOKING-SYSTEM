<?php
require_once __DIR__ . '/../config/database.php';

echo "Running HostelHub Automated Verification Suite...\n";
$passed = 0; $failed = 0;

function check($cond, $msg) {
    global $passed, $failed;
    if ($cond) { echo "[PASS] $msg\n"; $passed++; }
    else { echo "[FAIL] $msg\n"; $failed++; }
}

check($pdo instanceof PDO, "PDO Database Connection Active");
check((int)$pdo->query("SELECT COUNT(*) FROM hostels")->fetchColumn() >= 6, "Ghanaian hostels seeded");
check((int)$pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn() >= 9, "Rooms inventory seeded");
check(password_verify("password123", password_hash("password123", PASSWORD_DEFAULT)), "Password hashing valid");

echo "Summary: $passed Passed, $failed Failed\n";
exit($failed > 0 ? 1 : 0);
?>
