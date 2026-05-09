<?php
// ============================================
// ONE-TIME SETUP SCRIPT
// Run this once to fix admin and user passwords
// Then DELETE this file for security
// ============================================
require_once 'config.php';

$done = false;
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['auto'])) {
    // Fix admin password to "admin123"
    $admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
    $result = mysqli_query($conn, "UPDATE admins SET password = '$admin_pass' WHERE username = 'admin'");
    if (mysqli_affected_rows($conn) === 0) {
        // Admin doesn't exist yet, insert
        mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('admin', '$admin_pass')");
        $messages[] = "✅ Admin account created (username: admin, password: admin123)";
    } else {
        $messages[] = "✅ Admin password reset to: admin123";
    }

    // Fix sample user passwords to "password123"
    $user_pass = password_hash('password123', PASSWORD_DEFAULT);
    mysqli_query($conn, "UPDATE users SET password = '$user_pass'");
    $messages[] = "✅ Sample user passwords reset to: password123";

    $done = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Online Earning Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .setup-card {
            max-width: 520px; margin: 60px auto; background: white;
            border-radius: 16px; padding: 40px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            border-top: 4px solid #2563eb;
        }
        .msg { background: #f0fdf4; border-left: 4px solid #22c55e; border-radius: 8px; padding: 12px 16px; margin: 8px 0; color: #166534; }
        .warn { background: #fff7ed; border-left: 4px solid #f59e0b; border-radius: 8px; padding: 12px 16px; margin-top: 16px; color: #92400e; font-size: 0.88rem; }
    </style>
</head>
<body>
<div class="setup-card">
    <div style="font-size:1.4rem;font-weight:800;color:#1e3a8a;margin-bottom:6px;">
        Earning<span style="color:#f59e0b;">Guide</span> Setup
    </div>
    <h4 style="font-weight:700;margin-bottom:8px;">Fix Admin Password</h4>
    <p style="color:#64748b;font-size:0.92rem;margin-bottom:24px;">
        This script resets the admin password to <strong>admin123</strong> and sample user passwords to <strong>password123</strong> using proper PHP password hashing.
    </p>

    <?php if ($done): ?>
        <?php foreach ($messages as $msg): ?>
        <div class="msg"><?php echo $msg; ?></div>
        <?php endforeach; ?>

        <div style="margin-top:24px;background:#eff6ff;border-radius:10px;padding:16px;">
            <strong style="color:#1e3a8a;">Credentials set successfully!</strong>
            <ul style="margin:10px 0 0;padding-left:20px;color:#374151;font-size:0.92rem;line-height:2;">
                <li><strong>Admin:</strong> username = admin, password = admin123</li>
                <li><strong>User:</strong> email = john@example.com, password = password123</li>
            </ul>
        </div>

        <div class="warn">
            ⚠️ <strong>Security:</strong> Delete <code>setup.php</code> from your project folder after logging in successfully.
        </div>

        <div style="margin-top:20px;display:flex;gap:10px;">
            <a href="dashboard/login.php" style="background:#2563eb;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.9rem;">
                Go to Admin Login
            </a>
            <a href="index.php" style="background:#f1f5f9;color:#374151;padding:10px 20px;border-radius:8px;text-decoration:none;font-weight:600;font-size:0.9rem;">
                Go to Website
            </a>
        </div>

    <?php else: ?>
        <form method="POST">
            <div style="background:#fef2f2;border-left:4px solid #ef4444;border-radius:8px;padding:12px 16px;margin-bottom:20px;color:#991b1b;font-size:0.88rem;">
                ⚠️ This will reset the admin password to <strong>admin123</strong>. Run this only once.
            </div>
            <button type="submit" style="background:#2563eb;color:white;border:none;padding:12px 28px;border-radius:10px;font-weight:700;font-size:1rem;cursor:pointer;width:100%;">
                Fix Passwords Now
            </button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
