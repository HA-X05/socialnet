<nav class="menubar">
    <div class="nav-container">
        <a href="/index.php" class="brand">SocialNet</a>
        <ul class="nav-links">
            <li><a href="/index.php">Home</a></li>
            <li><a href="/setting.php">Setting</a></li>
            <li><a href="/profile.php">Profile</a></li>
            <li><a href="/about.php">About</a></li>
            <?php if (isAdmin()): ?>
                <li><a href="/admin/dashboard.php" style="color: #ffcc00;">Admin</a></li>
            <?php endif; ?>
            <li><a href="/signout.php" class="btn-signout">SignOut</a></li>
        </ul>
    </div>
</nav>
