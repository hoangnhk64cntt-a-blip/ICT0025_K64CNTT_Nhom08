<?php
class LoginController extends BaseController {
    public function login(): void {
        verify_csrf();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $st = $this->pdo->prepare('SELECT * FROM users WHERE username=? OR email=? LIMIT 1');
            $st->execute([$username, $username]);
            $u = $st->fetch();

            if ($u && password_verify($password, $u['password']) && $u['status'] === 'active') {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $u['id'];
                $this->pdo->prepare('UPDATE users SET last_login=NOW() WHERE id=?')->execute([$u['id']]);
                redirect('index.php?page=dashboard');
            } else {
                $error = 'Thông tin đăng nhập không đúng hoặc tài khoản đã bị khóa.';
            }
        }

        require __DIR__ . '/../views/dang_nhap.php';
    }
}
