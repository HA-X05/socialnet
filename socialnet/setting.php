<?php
require_once __DIR__ . '/includes/config.php';
checkLogin();

$message = '';
$error = '';

// Fetch current description
$stmt = $pdo->prepare("SELECT description FROM account WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
$currentDescription = $user['description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $description = trim($_POST['description']);
    
    try {
        $stmt = $pdo->prepare("UPDATE account SET description = ? WHERE id = ?");
        $stmt->execute([$description, $_SESSION['user_id']]);
        $currentDescription = $description;
        $message = "Profile updated successfully!";
    } catch (Exception $e) {
        $error = "Update failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | SocialNet</title>
    <link rel="stylesheet" href="/socialnet/css/style.css">
</head>
<body>
    <?php include 'includes/menubar.php'; ?>

    <div class="container">
        <div class="card">
            <h1>Edit Profile Content</h1>
            <p style="margin-bottom: 2rem; color: var(--text-dim);">Update your profile description that others will see.</p>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Profile Description</label>
                    <textarea name="description" rows="8" placeholder="Tell us about yourself..."><?php echo htmlspecialchars($currentDescription); ?></textarea>
                </div>
                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>
</body>
</html>
