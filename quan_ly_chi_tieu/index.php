<?php
// Khởi động session để lưu trạng thái đăng nhập và dữ liệu dùng tạm
session_start();

// __DIR__ là thư mục chứa file index.php hiện tại
// require nạp file ngay lập tức; nếu file không tồn tại thì chương trình dừng

require __DIR__ . '/config/database.php'; // Tạo biến $pdo để kết nối MySQL
require __DIR__ . '/app/ho_tro.php'; // Nạp các hàm dùng chung: redirect, csrf, flash, money...
require __DIR__ . '/app/controllers/ControllerCoSo.php'; // Nạp BaseController làm lớp cha

// Nạp từng Controller chịu trách nhiệm xử lý một nhóm chức năng
require __DIR__ . '/app/controllers/DangNhapController.php'; // Controller đăng nhập
require __DIR__ . '/app/controllers/DangKyController.php'; // Controller đăng ký
require __DIR__ . '/app/controllers/DangXuatController.php'; // Controller đăng xuất
require __DIR__ . '/app/controllers/TongQuanController.php'; // Controller trang tổng quan
require __DIR__ . '/app/controllers/GiaoDichController.php'; // Controller giao dịch
require __DIR__ . '/app/controllers/ViTienController.php'; // Controller ví tiền
require __DIR__ . '/app/controllers/DanhMucController.php'; // Controller danh mục
require __DIR__ . '/app/controllers/NganSachController.php'; // Controller ngân sách
require __DIR__ . '/app/controllers/MucTieuController.php'; // Controller mục tiêu tài chính
require __DIR__ . '/app/controllers/BaoCaoController.php'; // Controller báo cáo
require __DIR__ . '/app/controllers/CaNhanController.php'; // Controller thông tin cá nhân
require __DIR__ . '/app/controllers/QuanTriController.php'; // Controller trang quản trị

// $_GET['page'] lấy tên trang từ URL, ví dụ: index.php?page=wallets
// Nếu URL không có page:
// - Người đã đăng nhập sẽ vào dashboard
// - Người chưa đăng nhập sẽ vào login
$page = $_GET['page'] ?? (isset($_SESSION['user_id']) ? 'dashboard' : 'login');

// Mảng chứa các trang công khai, không bắt buộc đăng nhập
$publicPages = ['login', 'register'];

// Nếu trang hiện tại không công khai nhưng chưa đăng nhập:
// chuyển hướng sang trang login bằng hàm redirect trong ho_tro.php
// in_array(..., true) yêu cầu so sánh đúng cả giá trị và kiểu dữ liệu
if (!in_array($page, $publicPages, true) && empty($_SESSION['user_id'])) redirect('index.php?page=login');

// Nếu người đã đăng nhập vẫn truy cập trang login hoặc register:
// chuyển họ về dashboard để tránh đăng nhập lại
if (in_array($page, $publicPages, true) && !empty($_SESSION['user_id'])) redirect('index.php?page=dashboard');

// switch kiểm tra giá trị $page và gọi đúng Controller tương ứng
switch ($page) {
    // Tạo đối tượng LoginController, truyền $pdo vào, rồi gọi phương thức login()
    case 'login': (new LoginController($pdo))->login(); break;

    // Tạo đối tượng RegisterController, truyền $pdo vào, rồi gọi phương thức register()
    case 'register': (new RegisterController($pdo))->register(); break;

    // Tạo đối tượng LogoutController để xóa session đăng nhập
    case 'logout': (new LogoutController($pdo))->logout(); break;

    // Mở trang tổng quan bằng DashboardController
    case 'dashboard': (new DashboardController($pdo))->dashboard(); break;

    // Mở trang danh sách và xử lý giao dịch thu/chi
    case 'transactions': (new TransactionController($pdo))->transactions(); break;

    // Mở trang quản lý ví tiền
    case 'wallets': (new WalletController($pdo))->wallets(); break;

    // Mở trang quản lý danh mục thu/chi
    case 'categories': (new CategoryController($pdo))->categories(); break;

    // Mở trang quản lý ngân sách
    case 'budgets': (new BudgetController($pdo))->budgets(); break;

    // Mở trang quản lý mục tiêu tài chính
    case 'goals': (new GoalController($pdo))->goals(); break;

    // Mở trang báo cáo thống kê
    case 'reports': (new ReportController($pdo))->reports(); break;

    // Mở trang thông tin cá nhân
    case 'profile': (new ProfileController($pdo))->profile(); break;

    // Mở trang quản trị dành cho tài khoản admin
    case 'admin': (new AdminController($pdo))->admin(); break;

    // Trường hợp giá trị page không thuộc danh sách trang ở trên
    // Đặt mã HTTP 404 và hiển thị thông báo
    default: http_response_code(404); echo 'Không tìm thấy trang.';
}