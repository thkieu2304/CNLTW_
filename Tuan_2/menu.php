<!-- menu.php -->
<?php
// Bắt đầu session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav style="background-color: #f0f0f0; padding: 10px;">
    <ul style="list-style-type: none; margin: 0; padding: 0; overflow: hidden;">
        <li style="float: left; margin-right: 20px;"><a href="index.php">Trang Chủ</a></li>
        <li style="float: left; margin-right: 20px;"><a href="contact.php">Liên Hệ</a></li>
        <li style="float: left;">
            <?php
            // g. Hiển thị tên người dùng nếu đã đăng nhập, ngược lại hiển thị link đăng nhập
            if (isset($_SESSION['username'])) {
                echo 'Xin chào bạn ' . htmlspecialchars($_SESSION['username']);
            } else {
                echo '<a href="login.php">Đăng Nhập</a>';
            }
            ?>
        </li>
    </ul>
</nav>