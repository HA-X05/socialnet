<?php
require_once __DIR__ . '/includes/config.php';
checkLogin();

// Fetch other users
$stmt = $pdo->prepare("SELECT id, username, fullname FROM account WHERE id != ? LIMIT 20");
$stmt->execute([$_SESSION['user_id']]);
$otherUsers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | SocialNet</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include 'includes/menubar.php'; ?>

    <div class="container">
        <div class="card" style="margin-bottom: 2rem;">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['fullname']); ?>!</h1>
            <p style="color: var(--text-dim);">Username: @<?php echo htmlspecialchars($_SESSION['username']); ?></p>
        </div>

        <div class="card">
            <h2>Other Users</h2>
            <div class="user-list">
                <?php if (empty($otherUsers)): ?>
                    <p style="color: var(--text-dim); text-align: center;">No other users found in the system.</p>
                <?php else: ?>
                    <?php foreach ($otherUsers as $user): ?>
                        <div class="user-item">
                            <div class="user-info">
                                <span class="name"><?php echo htmlspecialchars($user['fullname']); ?></span>
                                <span class="username">@<?php echo htmlspecialchars($user['username']); ?></span>
                            </div>
                            <a href="/profile.php?owner=<?php echo urlencode($user['username']); ?>&CSRF=<?php echo $_SESSION['csrf_token']; ?>" class="btn-view">View Profile</a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
