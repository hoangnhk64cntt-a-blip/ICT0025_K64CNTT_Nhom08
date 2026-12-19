<!doctype html>
<!-- Chỉ ra tài liệu HTML5 và ngôn ngữ chính của trang là tiếng Việt -->
<html lang="vi">
<head>
    <!-- Mã hóa ký tự UTF-8 để hiển thị tiếng Việt đúng -->
    <meta charset="utf-8">

    <!-- Giúp trang co giãn theo chiều rộng màn hình trên điện thoại -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- e() chuyển đổi ký tự đặc biệt rồi đưa tiêu đề trang vào thẻ title -->
    <!-- <?= $title ?> là cú pháp rút gọn của <?php echo $title; ?> -->
    <title><?= e($title) ?> · Quản lý chi tiêu cá nhân</title>

    <!-- Nạp file CSS để định dạng giao diện -->
    <link rel="stylesheet" href="public/assets/style.css">

    <!-- Nạp thư viện Chart.js từ CDN để vẽ biểu đồ -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<!-- Thêm class app-body để CSS nhận diện giao diện chính của ứng dụng -->
<body class="app-body">

<!-- Khung bao toàn bộ trang -->
<div class="app-shell">

    <!-- Thanh menu bên trái -->
    <aside class="sidebar">
        <!-- Logo thương hiệu, liên kết bấm vào sẽ quay về trang tổng quan -->
        <a class="brand" href="index.php?page=dashboard">
            <!-- Ảnh logo ví tiền, alt dùng cho trình đọc màn hình và khi ảnh lỗi -->
            <img src="public/assets/wallet-mark.png" alt="Logo ví tiền" class="brand-mark">

            <!-- Tên ứng dụng và mô tả ngắn -->
            <span class="brand-copy">
                <b>Quản lý chi tiêu<br>cá nhân</b>
                <small>Quản lý tài chính cá nhân</small>
            </span>
        </a>

        <!-- Khu vực chứa các nhóm menu -->
        <div class="sidebar-menu">

            <!-- Nhóm menu quản lý tài chính -->
            <section class="sidebar-group">
                <div class="sidebar-group-title">QUẢN LÝ TÀI CHÍNH</div>
                <nav class="sidebar-nav">
                    <?php
                    // Mảng nav chứa dữ liệu để tạo menu bằng vòng lặp
                    // Mỗi phần tử gồm: tên page, ký hiệu icon và nhãn hiển thị
                    $nav = [
                        ['dashboard', '⌂', 'Tổng quan'],
                        ['transactions', '⇄', 'Giao dịch'],
                        ['wallets', '▤', 'Ví tiền'],
                        ['categories', '◆', 'Danh mục'],
                        ['budgets', '◎', 'Ngân sách'],
                        ['goals', '⚑', 'Mục tiêu'],
                        ['reports', '▥', 'Báo cáo'],
                    ];

                    // Tách từng mảng con thành $pageKey, $symbol và $label
                    // endforeach thay for (...) { } để dễ lồng HTML
                    foreach ($nav as [$pageKey, $symbol, $label]):
                    ?>
                        <a
                            class="nav-link <?= ($_GET['page'] ?? 'dashboard') === $pageKey ? 'active' : '' ?>"
                            href="index.php?page=<?= $pageKey ?>"
                        >
                            <!-- Nếu page trên URL trùng pageKey thì thêm class active -->
                            <span class="nav-symbol"><?= $symbol ?></span>
                            <span class="nav-label"><?= $label ?></span>
                            <span class="nav-dot" aria-hidden="true"></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </section>

            <!-- Nhóm menu tài khoản -->
            <section class="sidebar-group account-group">
                <div class="sidebar-group-title">TÀI KHOẢN</div>
                <nav class="sidebar-nav">
                    <!-- Menu Cá nhân: thêm class active khi đang ở trang profile -->
                    <a class="nav-link <?= ($_GET['page'] ?? '') === 'profile' ? 'active' : '' ?>" href="index.php?page=profile">
                        <!-- Icon người dùng được vẽ bằng SVG -->
                        <span class="nav-symbol">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                            </svg>
                        </span>
                        <span class="nav-label">Cá nhân</span>
                        <span class="nav-dot" aria-hidden="true"></span>
                    </a>

                    <?php
                    // Chỉ hiển thị menu Quản trị khi tài khoản có role là admin
                    // ?? '' tránh lỗi khi mảng không có khóa role
                    ?>
                    <?php if (($user['role'] ?? '') === 'admin'): ?>
                        <a class="nav-link <?= ($_GET['page'] ?? '') === 'admin' ? 'active' : '' ?>" href="index.php?page=admin">
                            <span class="nav-symbol">⚙</span>
                            <span class="nav-label">Quản trị</span>
                            <span class="nav-dot" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>
                </nav>
            </section>
        </div>

        <!-- Liên kết đăng xuất -->
        <a class="logout" href="index.php?page=logout"><span>⇥</span> Đăng xuất</a>
    </aside>

    <!-- Khu vực nội dung chính bên phải menu -->
    <main class="main">
        <!-- Thanh tiêu đề phía trên -->
        <header class="topbar">
            <div class="page-heading">
                <span class="eyebrow">SỔ THU CHI CÁ NHÂN</span>
                <!-- Hiển thị tiêu đề trang đã được mã hóa an toàn -->
                <h1><?= e($title) ?></h1>
                <p>Theo dõi thu nhập, chi tiêu, ví tiền và ngân sách của bạn.</p>
            </div>

            <!-- Khu vực tài khoản ở góc trên bên phải -->
            <div class="top-actions">
                <a class="account-pill" href="index.php?page=profile" style="text-decoration:none;color:inherit;">
                    <span class="account-avatar" style="display:inline-flex;align-items:center;justify-content:center;">
                        <!-- Icon đại diện người dùng -->
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                        </svg>
                    </span>

                    <!-- Hiển thị tên người dùng; nếu không có tên thì hiện 'Người dùng' -->
                    <b><?= e($user['full_name'] ?? 'Người dùng') ?></b>
                </a>
            </div>
        </header>

        <!-- Khu vực chứa nội dung của từng trang -->
        <section class="page-content">
            <?php
            // Lặp qua hai loại thông báo: success và error
            foreach (['success', 'error'] as $kind):
                // flash() lấy thông báo trong session rồi xóa nó sau khi lấy
                if ($message = flash($kind)):
            ?>
                <!-- Thêm class alert và loại thông báo để CSS tô màu phù hợp -->
                <div class="alert <?= $kind ?>"><?= e($message) ?></div>
            <?php endif; endforeach; ?>

            <?php
            // Nạp nội dung con của trang hiện tại
            // Ví dụ: dang_nhap.php, tong_quan.php, giao_dich.php...
            require $content;
            ?>
        </section>

        <!-- Chân trang: date('Y') lấy năm hiện tại -->
        <footer>© <?= date('Y') ?> Quản lý chi tiêu cá nhân · Quản lý tài chính cá nhân thông minh</footer>
    </main>
</div>

<!-- Nạp JavaScript để xử lý tương tác ở phía trình duyệt -->
<script src="public/assets/app.js"></script>
</body>
</html>