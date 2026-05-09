<?php
// Login Page
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) redirect('index.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        // Find user by email
        $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user['password'])) {
            // Login successful - set session
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email']= $user['email'];
            redirect('index.php');
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <!-- Logo -->
        <div style="text-align:center;margin-bottom:28px;">
            <a href="index.php" style="font-size:1.5rem;font-weight:800;color:#1e3a8a;text-decoration:none;">
                Earning<span style="color:#f59e0b;">Guide</span>
            </a>
        </div>

        <h2>Welcome Back</h2>
        <p class="auth-subtitle">Sign in to your account to continue</p>

        <?php if ($error): ?>
        <div class="alert-custom alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Email Address</label>
                <input type="email" name="email" class="form-control"
                    placeholder="you@example.com"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn-primary-full">Login to My Account</button>
        </form>

        <div style="text-align:center;margin-top:24px;font-size:0.9rem;color:#6b7280;">
            Don't have an account?
            <a href="signup.php" style="color:#2563eb;font-weight:600;">Sign Up Free</a>
        </div>

        <div style="text-align:center;margin-top:12px;">
            <a href="index.php" style="font-size:0.85rem;color:#9ca3af;text-decoration:none;">
                &larr; Back to Home
            </a>
        </div>

        <!-- Demo credentials hint -->
        <div style="margin-top:20px;background:#f9fafb;border-radius:10px;padding:12px 16px;font-size:0.82rem;color:#6b7280;">
            <strong>Demo:</strong> john@example.com / password123
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
