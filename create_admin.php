<?php
/**
 * Script để khởi tạo tài khoản Admin nhanh chóng.
 * Sau khi chạy xong file này, hãy xóa nó để đảm bảo bảo mật.
 */

require_once __DIR__ . '/socialnet/includes/config.php';

$username = 'admin';
$password = 'admin123';
$fullname = 'Quản trị viên';
$description = 'Tài khoản admin mặc định được tạo tự động.';

try {
    // Kiểm tra xem user đã tồn tại chưa
    $stmt = $pdo->prepare("SELECT id FROM account WHERE username = ?");
    $stmt->execute([$username]);
    
    if ($stmt->fetch()) {
        echo "<h2 style='color: orange;'>Tài khoản admin đã tồn tại!</h2>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO account (username, fullname, password, description) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $fullname, $hashedPassword, $description]);
        
        echo "<h2 style='color: green;'>Tạo tài khoản Admin thành công!</h2>";
        echo "<p>Username: <b>$username</b></p>";
        echo "<p>Password: <b>$password</b></p>";
        echo "<p><i>Lưu ý: Hãy xóa file này (create_admin.php) ngay sau khi chạy xong.</i></p>";
    }
} catch (Exception $e) {
    echo "<h2 style='color: red;'>Lỗi: " . $e->getMessage() . "</h2>";
}
?>
<br>
<a href="/socialnet/signin.php">Đi đến trang Đăng nhập</a>
