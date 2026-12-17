<?php
class RegisterController extends BaseController {
    public function register(): void {
        verify_csrf();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['full_name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass = $_POST['password'] ?? '';

            if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
                $error = 'Vui lòng nhập đủ thông tin hợp lệ. Mật khẩu tối thiểu 6 ký tự.';
            } else {
                $st = $this->pdo->prepare('SELECT id FROM users WHERE username=? OR email=?');
                $st->execute([$username, $email]);

                if ($st->fetch()) {
                    $error = 'Tên đăng nhập hoặc email đã được sử dụng.';
                } else {
                    $this->pdo->prepare('INSERT INTO users(full_name,username,email,password) VALUES(?,?,?,?)')
                        ->execute([$name, $username, $email, password_hash($pass, PASSWORD_DEFAULT)]);
                    $id = (int) $this->pdo->lastInsertId();
                    $this->pdo->prepare('INSERT INTO wallets(user_id,name,type,balance,color) VALUES(?,?,?,?,?)')
                        ->execute([$id, 'Tiền mặt', 'cash', 0, '#4c9b7a']);

                    $defaults = [
                        ['Ăn uống', 'expense', '#d77b78', 'utensils'],
                        ['Đi lại', 'expense', '#6e9fb5', 'car'],
                        ['Mua sắm', 'expense', '#9b83b5', 'shopping-bag'],
                        ['Học tập', 'expense', '#c2a76e', 'book'],
                        ['Nhà ở', 'expense', '#c49b6a', 'home'],
                        ['Giải trí', 'expense', '#82a99a', 'film'],
                        ['Lương', 'income', '#4c9b7a', 'briefcase'],
                        ['Thưởng', 'income', '#6e9fb5', 'gift']
                    ];
                    $ins = $this->pdo->prepare('INSERT INTO categories(user_id,name,type,color,icon) VALUES(?,?,?,?,?)');
                    foreach ($defaults as $c) {
                        $ins->execute([$id, ...$c]);
                    }

                    flash('success', 'Tạo tài khoản thành công. Bạn có thể đăng nhập.');
                    redirect('index.php?page=login');
                }
            }
        }

        require __DIR__ . '/../views/dang_ky.php';
    }
}
