<?php
// Signup Page
require_once 'config.php';

// Redirect if already logged in
if (isLoggedIn()) redirect('index.php');

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($conn, $_POST['name']);
    $email    = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($name) < 2) {
        $error = 'Name must be at least 2 characters.';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if email already exists
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'This email is already registered. Please login instead.';
        } else {
            // Hash password and insert user
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed')");

            $success = 'Account created successfully! You can now login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - <?php echo SITE_NAME; ?></title>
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

        <h2>Create Account</h2>
        <p class="auth-subtitle">Join thousands of learners today — it's free!</p>

        <?php if ($error): ?>
        <div class="alert-custom alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
        <div class="alert-custom alert-success">
            <?php echo $success; ?>
            <a href="login.php" style="font-weight:700;color:#166534;"> Login Now &rarr;</a>
        </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Full Name</label>
                <input type="text" name="name" class="form-control"
                    placeholder="Your full name"
                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Email Address</label>
                <input type="email" name="email" class="form-control"
                    placeholder="you@example.com"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            </div>
            <div class="mb-4">
                <label class="form-label" style="font-weight:600;font-size:0.9rem;">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="btn-primary-full">Create My Free Account</button>
        </form>
        <?php endif; ?>

        <div style="text-align:center;margin-top:24px;font-size:0.9rem;color:#6b7280;">
            Already have an account?
            <a href="login.php" style="color:#2563eb;font-weight:600;">Login</a>
        </div>

        <div style="text-align:center;margin-top:12px;">
            <a href="index.php" style="font-size:0.85rem;color:#9ca3af;text-decoration:none;">
                &larr; Back to Home
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
