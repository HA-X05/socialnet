<?php
require_once __DIR__ . '/includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, username, fullname, password, role, status FROM account WHERE username = ?");
            $stmt->execute([$username]);
            
            $user = $stmt->fetch(); if (!$user) $error .= 'User not found in DB.'; else $error .= 'User found. ' . (password_verify($password, $user['password']) ? 'Pwd match.' : 'Pwd mismatch: ' . $user['password']);

            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] !== 'active') {
                    if ($user['status'] === 'pending') {
                        $error = "Your account is pending approval by an administrator.";
                    } else {
                        $error = "Your account has been suspended. Please contact support.";
                    }
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['role'] = $user['role'];
                    header("Location: /index.php");
                    exit();
                }
            } else {
                $error = "Invalid username or password.";
            }
        } catch (Exception $e) {
            $error = "System error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | SocialNet</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container" style="max-width: 450px;">
        <div class="card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <h1 style="color: var(--primary); margin-bottom: 0.5rem;">SocialNet</h1>
                <p style="color: var(--text-dim);">Welcome back! Please sign in.</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="Enter password">
                </div>
                <button type="submit">Sign In</button>
            </form>
            
            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.9rem;">
                <span style="color: var(--text-dim);">Need an account?</span>
                <a href="/signup.php" style="color: var(--primary); text-decoration: none; font-weight: 600;">Sign Up</a>
            </div>
        </div>
    </div>
</body>
</html>
