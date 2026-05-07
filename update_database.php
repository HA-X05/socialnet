<?php
require_once __DIR__ . '/socialnet/includes/config.php';

try {
    echo "<h2>Đang cập nhật Cơ sở dữ liệu...</h2>";

    // 1. Thêm cột role
    try {
        $pdo->exec("ALTER TABLE account ADD COLUMN role VARCHAR(20) DEFAULT 'user' AFTER description");
        echo "<p style='color: green;'>- Đã thêm cột 'role' thành công.</p>";
    } catch (Exception $e) {
        echo "<p style='color: orange;'>- Cột 'role' có thể đã tồn tại hoặc có lỗi: " . $e->getMessage() . "</p>";
    }

    // 2. Thêm cột status
    try {
        $pdo->exec("ALTER TABLE account ADD COLUMN status VARCHAR(20) DEFAULT 'pending' AFTER role");
        echo "<p style='color: green;'>- Đã thêm cột 'status' thành công.</p>";
    } catch (Exception $e) {
        echo "<p style='color: orange;'>- Cột 'status' có thể đã tồn tại hoặc có lỗi: " . $e->getMessage() . "</p>";
    }

    // 3. Cập nhật tài khoản admin hiện có (nếu có) thành admin/active
    $stmt = $pdo->prepare("UPDATE account SET role = 'admin', status = 'active' WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>- Đã cập nhật quyền Admin cho tài khoản 'admin'.</p>";
    } else {
        echo "<p style='color: blue;'>- Không tìm thấy tài khoản 'admin' để cập nhật (Bạn có thể tạo mới sau).</p>";
    }

    echo "<h3 style='color: green;'>Hoàn tất! Bây giờ bạn đã có thể đăng nhập.</h3>";
    echo "<a href='/socialnet/signin.php'>Quay lại trang Đăng nhập</a>";

} catch (Exception $e) {
    echo "<h2 style='color: red;'>Lỗi nghiêm trọng: " . $e->getMessage() . "</h2>";
}
?>
