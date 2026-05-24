<?php
require_once __DIR__ . '/../includes/config.php';

checkLogin();
if (!isAdmin()) {
    header("Location: /index.php");
    exit();
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "CSRF verification failed. Invalid token.";
    } else {
    $username = trim($_POST['username']);
    $fullname = trim($_POST['fullname']);
    $password = $_POST['password'];
    $description = trim($_POST['description']);

    if (empty($username) || empty($fullname) || empty($password)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            // Check if username exists
            $stmt = $pdo->prepare("SELECT id FROM account WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = "Username already exists.";
            } else {
                $role = $_POST['role'] ?? 'user';
                $status = $_POST['status'] ?? 'pending';
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO account (username, fullname, password, description, role, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$username, $fullname, $hashedPassword, $description, $role, $status]);
                $message = "User created successfully!";
            }
        } catch (Exception $e) {
            $error = "System error: " . $e->getMessage();
        }
        }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Create New User | SocialNet</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Create New User</h1>
            <p style="margin-bottom: 2rem; color: var(--text-dim);">Admin interface to manually add system users.</p>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required placeholder="e.g. johndoe">
                </div>
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="fullname" required placeholder="e.g. John Doe">
                </div>
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Brief bio..."></textarea>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Initial Status</label>
                        <select name="status">
                            <option value="pending">Pending Approval</option>
                            <option value="active">Active (Auto-approve)</option>
                        </select>
                    </div>
                </div>
                <button type="submit">Create User</button>
            </form>
            
            <div style="margin-top: 2rem; text-align: center;">
                <a href="/signin.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">Go to Sign In</a>
            </div>
        </div>
    </div>
</body>
</html>
