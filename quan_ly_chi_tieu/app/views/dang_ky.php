<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng ký · Quản lý chi tiêu cá nhân</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body class="auth-body">
    <div class="auth-brand">
        <img src="public/assets/wallet-mark.png" alt="Logo Quản lý chi tiêu cá nhân" class="auth-brand-mark">
        <h1>Quản lý chi tiêu cá nhân</h1>
        <p>Bắt đầu hành trình quản lý tài chính thông minh.</p>
    </div>

    <div class="auth-card">
        <h2>Tạo tài khoản</h2>
        <p class="muted">Đăng ký miễn phí để bắt đầu.</p>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <label for="full_name">Họ và tên</label>
            <input id="full_name" name="full_name" required placeholder="Nguyễn Văn A">

            <label for="username">Tên đăng nhập</label>
            <input id="username" name="username" required placeholder="nguyenvana">

            <label for="email">Email</label>
            <input id="email" type="email" name="email" required placeholder="email@example.com">

            <label for="password">Mật khẩu</label>
            <div class="password-wrap">
                <input id="password" type="password" name="password" required minlength="6" placeholder="Tối thiểu 6 ký tự">
                <button type="button" class="show-pass" data-toggle="password">Hiện</button>
            </div>

            <button class="btn btn-primary full" type="submit">Tạo tài khoản</button>
        </form>

        <p class="auth-bottom">
            Đã có tài khoản? <a href="index.php?page=login">Đăng nhập</a>
        </p>
    </div>

    <div class="auth-foot">Thông tin của bạn được lưu riêng theo tài khoản.</div>
    <script src="public/assets/app.js"></script>
</body>
</html>
