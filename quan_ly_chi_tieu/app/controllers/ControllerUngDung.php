<?php
require_once __DIR__ . '/ControllerCoSo.php';
require_once __DIR__ . '/TongQuanController.php';
require_once __DIR__ . '/GiaoDichController.php';
require_once __DIR__ . '/ViTienController.php';
require_once __DIR__ . '/DanhMucController.php';
require_once __DIR__ . '/NganSachController.php';
require_once __DIR__ . '/MucTieuController.php';
require_once __DIR__ . '/BaoCaoController.php';
require_once __DIR__ . '/CaNhanController.php';
require_once __DIR__ . '/QuanTriController.php';

class AppController {
    public function __construct(private PDO $pdo) {}

    public function dashboard(): void { (new DashboardController($this->pdo))->dashboard(); }
    public function transactions(): void { (new TransactionController($this->pdo))->transactions(); }
    public function wallets(): void { (new WalletController($this->pdo))->wallets(); }
    public function categories(): void { (new CategoryController($this->pdo))->categories(); }
    public function budgets(): void { (new BudgetController($this->pdo))->budgets(); }
    public function goals(): void { (new GoalController($this->pdo))->goals(); }
    public function reports(): void { (new ReportController($this->pdo))->reports(); }
    public function profile(): void { (new ProfileController($this->pdo))->profile(); }
    public function admin(): void { (new AdminController($this->pdo))->admin(); }
}
