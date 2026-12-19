<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập · Quản lý chi tiêu cá nhân</title>
    <link rel="stylesheet" href="public/assets/style.css">
</head>
<body class="auth-body">
    <div class="auth-brand">
        <img src="public/assets/wallet-mark.png" alt="Logo Quản lý chi tiêu cá nhân" class="auth-brand-mark">
        <h1>Quản lý chi tiêu cá nhân</h1>
        <p>Kiểm soát thu nhập · Làm chủ chi tiêu · Chạm tới mục tiêu</p>
    </div>

    <div class="auth-card">
        <h2>Chào mừng trở lại!</h2>
        <p class="muted">Đăng nhập để quản lý tài chính của bạn.</p>

        <?php if ($message = flash('success')): ?>
            <div class="alert success"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <label for="username">Tên đăng nhập hoặc email</label>
            <input id="username" name="username" required autocomplete="username" placeholder="Nhập tên đăng nhập hoặc email">

            <label for="password">Mật khẩu</label>
            <div class="password-wrap">
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Nhập mật khẩu">
                <button type="button" class="show-pass" data-toggle="password">Hiện</button>
            </div>

            <button class="btn btn-primary full" type="submit">Đăng nhập</button>
        </form>

        <p class="auth-bottom">
            Chưa có tài khoản? <a href="index.php?page=register">Đăng ký ngay</a>
        </p>
    </div>

    <div class="auth-foot">An tâm quản lý tài chính của bạn mỗi ngày.</div>
    <script src="public/assets/app.js"></script>
</body>
</html>
