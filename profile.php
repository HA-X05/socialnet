<?php
require_once __DIR__ . '/includes/config.php';
checkLogin();

$ownerUsername = $_GET['owner'] ?? $_SESSION['username'];
$isOwnProfile = ($ownerUsername === $_SESSION['username']);

// ATT-1 MITIGATION: Check CSRF Token and Eligibility
if (isset($_GET['owner'])) {
    if (!isset($_GET['CSRF']) || !hash_equals($_SESSION['csrf_token'], $_GET['CSRF'])) {
        $error = "CSRF Verification Failed. Invalid Token.";
    } elseif (!$isOwnProfile && !isAdmin()) {
        $error = "Unauthorized. You are not eligible to view this profile.";
    }
}

// ATT-4 MITIGATION: Parameterized queries to prevent SQLi
if (!isset($error)) {
    try {
        $sql = "SELECT username, fullname, description FROM account WHERE username = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ownerUsername]);
        
        $profileUser = $stmt->fetch();

        if (!$profileUser) {
            $error = "User not found.";
        }
    } catch (Exception $e) {
        $error = "System error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?php echo htmlspecialchars($ownerUsername); ?> | SocialNet</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <?php include 'includes/menubar.php'; ?>

    <div class="container">
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
            <div style="text-align: center;"><a href="/index.php" class="btn-view">Go Home</a></div>
        <?php else: ?>
            <div class="card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($profileUser['fullname'], 0, 1)); ?>
                    </div>
                    <h1><?php echo htmlspecialchars($profileUser['fullname']); ?></h1>
                    <p style="color: var(--text-dim);">@<?php echo htmlspecialchars($profileUser['username']); ?></p>
                    <?php if ($isOwnProfile): ?>
                        <div style="margin-top: 1rem;">
                            <a href="/setting.php" class="btn-view" style="font-size: 0.8rem;">Edit My Profile</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="profile-content">
                    <h2>About Me</h2>
                    <div class="description-box">
                        <?php 
                        // ATT-6 MITIGATION: Prevent XSS
                        if (!empty($profileUser['description'])) {
                            echo nl2br(htmlspecialchars($profileUser['description']));
                        } else {
                            echo '<em style="color: var(--text-dim);">No description provided.</em>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
