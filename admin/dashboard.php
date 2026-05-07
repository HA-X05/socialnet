<?php
require_once __DIR__ . '/../socialnet/includes/config.php';

// Check if user is logged in and is admin
checkLogin();
if (!isAdmin()) {
    header("Location: /socialnet/index.php");
    exit();
}

$message = '';
$error = '';

// Handle Status Update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $targetId = (int)$_GET['id'];
    $action = $_GET['action'];
    
    // Prevent self-modification for safety (optional)
    if ($targetId == $_SESSION['user_id'] && ($action === 'pending' || $action === 'suspended')) {
        $error = "You cannot deactivate your own account.";
    } else {
        try {
            $status = '';
            if ($action === 'approve') $status = 'active';
            elseif ($action === 'suspend') $status = 'suspended';
            elseif ($action === 'reset') $status = 'pending';
            
            if ($status) {
                $stmt = $pdo->prepare("UPDATE account SET status = ? WHERE id = ?");
                $stmt->execute([$status, $targetId]);
                $message = "User status updated successfully.";
            }
        } catch (Exception $e) {
            $error = "Error updating user: " . $e->getMessage();
        }
    }
}

// Fetch all users
$stmt = $pdo->query("SELECT id, username, fullname, role, status FROM account ORDER BY id DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SocialNet</title>
    <link rel="stylesheet" href="/socialnet/css/style.css">
    <style>
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        .admin-table th, .admin-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .admin-table th {
            background: rgba(255, 255, 255, 0.1);
            color: var(--primary);
        }
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .status-pending { background: #ffcc00; color: #000; }
        .status-active { background: #28a745; color: #fff; }
        .status-suspended { background: #dc3545; color: #fff; }
        
        .action-links a {
            margin-right: 0.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .approve-link { color: #28a745; }
        .suspend-link { color: #dc3545; }
        .reset-link { color: #ffcc00; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../socialnet/includes/menubar.php'; ?>

    <div class="container" style="max-width: 1000px; margin-top: 2rem;">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1>User Management</h1>
                <a href="/admin/newuser.php" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">Create New User</a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><b><?php echo htmlspecialchars($user['username']); ?></b></td>
                            <td><?php echo htmlspecialchars($user['fullname']); ?></td>
                            <td><?php echo ucfirst($user['role']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $user['status']; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td class="action-links">
                                <?php if ($user['status'] !== 'active'): ?>
                                    <a href="?action=approve&id=<?php echo $user['id']; ?>" class="approve-link">Approve</a>
                                <?php endif; ?>
                                
                                <?php if ($user['status'] === 'active' && $user['id'] != $_SESSION['user_id']): ?>
                                    <a href="?action=suspend&id=<?php echo $user['id']; ?>" class="suspend-link">Suspend</a>
                                <?php endif; ?>

                                <?php if ($user['status'] === 'suspended'): ?>
                                    <a href="?action=reset&id=<?php echo $user['id']; ?>" class="reset-link">Set Pending</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
