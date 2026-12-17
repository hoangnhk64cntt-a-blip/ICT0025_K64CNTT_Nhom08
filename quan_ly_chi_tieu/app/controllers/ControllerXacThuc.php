<?php
require_once __DIR__ . '/ControllerCoSo.php';
require_once __DIR__ . '/DangNhapController.php';
require_once __DIR__ . '/DangKyController.php';
require_once __DIR__ . '/DangXuatController.php';

class AuthController {
    public function __construct(private PDO $pdo) {}

    public function login(): void { (new LoginController($this->pdo))->login(); }
    public function register(): void { (new RegisterController($this->pdo))->register(); }
    public function logout(): void { (new LogoutController($this->pdo))->logout(); }
}
