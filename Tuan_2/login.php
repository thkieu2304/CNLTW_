<!-- login.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng Nhập</title>
</head>
<body>
    <?php
    // Bắt đầu session
    session_start();

    // Biến lưu lỗi
    $error = '';

    // Nếu form được submit
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        // a. Kiểm tra người dùng đã nhập tên, mật khẩu chưa
        // c. Báo lỗi khi để trống
        if (empty($username) || empty($password)) {
            $error = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
        } else {
            // b. Kiểm tra tên chỉ chứa ký tự a-z, A-Z và 0-9
            if (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                $error = 'Tên đăng nhập chỉ được chứa ký tự a-z, A-Z và 0-9.';
            } else {
                // d. Kiểm tra mật khẩu, nếu đúng thì lưu vào SESSION
                if ($password === '123') {
                    $_SESSION['username'] = $username;
                    echo '<p style="color: green;">Đăng nhập thành công!</p>';
                    // Chuyển hướng đến trang chủ
                    header('Location: index.php');
                    exit;
                } else {
                    $error = 'Mật khẩu không đúng.';
                }
            }
        }
    }
    ?>

    <!-- Include menu -->
    <?php include 'menu.php'; ?>

    <h1>Form Đăng Nhập</h1>
    <?php if ($error): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST" action="login.php">
        <label>Tên đăng nhập:</label>
        <input type="text" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"><br><br>
        <label>Mật khẩu:</label>
        <input type="password" name="password"><br><br>
        <input type="submit" value="Đăng Nhập">
    </form>
</body>
</html>