<?php
require_once __DIR__ . '/includes/config.php';
checkLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | SocialNet</title>
    <link rel="stylesheet" href="/socialnet/css/style.css">
</head>
<body>
    <?php include 'includes/menubar.php'; ?>

    <div class="container">
        <div class="card">
            <h1>About SocialNet</h1>
            <p style="margin-bottom: 2rem; color: var(--text-dim);">Application developed for the Social Network web application project.</p>
            
            <div style="padding: 2rem; background: rgba(15, 23, 42, 0.5); border-radius: 12px; border: 1px solid var(--border);">
                <div style="margin-bottom: 1.5rem;">
                    <h3 style="color: var(--primary); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Student Name</h3>
                    <p style="font-size: 1.25rem; font-weight: 600;">[Your Name Here]</p>
                </div>
                <div>
                    <h3 style="color: var(--primary); font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Student Number</h3>
                    <p style="font-size: 1.25rem; font-weight: 600;">[Your Student Number Here]</p>
                </div>
            </div>

            <div style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-dim);">
                <p>Built with PHP, MySQL, Nginx, and Linux.</p>
            </div>
        </div>
    </div>
</body>
</html>
