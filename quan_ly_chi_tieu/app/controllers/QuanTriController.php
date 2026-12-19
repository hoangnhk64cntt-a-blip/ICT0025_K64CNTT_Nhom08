<?php
class AdminController extends BaseController {
    public function admin(): void {
        $admin = require_admin($this->pdo);
        $this->post();

        if (isset($_POST['create_user'])) {
            $name = trim($_POST['full_name'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

            if ($name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
                flash('error', 'Vui lòng nhập đầy đủ thông tin hợp lệ. Mật khẩu tối thiểu 6 ký tự.');
            } else {
                $st = $this->pdo->prepare('SELECT id FROM users WHERE username=? OR email=?');
                $st->execute([$username, $email]);
                if ($st->fetch()) {
                    flash('error', 'Tên đăng nhập hoặc email đã được sử dụng.');
                } else {
                    $this->pdo->prepare('INSERT INTO users(full_name,username,email,password,role) VALUES(?,?,?,?,?)')
                        ->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
                    $uid = (int) $this->pdo->lastInsertId();
                    $this->pdo->prepare('INSERT INTO wallets(user_id,name,type,balance,color) VALUES(?,?,?,?,?)')
                        ->execute([$uid, 'Tiền mặt', 'cash', 0, '#4c9b7a']);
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
                    foreach ($defaults as $category) {
                        $ins->execute([$uid, ...$category]);
                    }
                    flash('success', 'Đã tạo tài khoản mới.');
                }
            }
            redirect('index.php?page=admin');
        }

        if (isset($_POST['toggle_user'])) {
            $id = (int) $_POST['id'];
            if ($id !== $admin['id']) {
                $this->pdo->prepare("UPDATE users SET status=IF(status='active','locked','active') WHERE id=?")
                    ->execute([$id]);
                flash('success', 'Đã thay đổi trạng thái tài khoản.');
            }
            redirect('index.php?page=admin');
        }

        if (isset($_POST['change_role'])) {
            $id = (int) $_POST['id'];
            $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
            if ($id === $admin['id']) {
                flash('error', 'Không thể thay đổi vai trò của chính tài khoản đang đăng nhập.');
            } elseif ($role === 'user') {
                $adminCount = (int) $this->pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
                if ($adminCount <= 1) {
                    flash('error', 'Hệ thống cần ít nhất một tài khoản admin.');
                } else {
                    $this->pdo->prepare("UPDATE users SET role='user' WHERE id=?")->execute([$id]);
                    flash('success', 'Đã cập nhật vai trò tài khoản.');
                }
            } else {
                $this->pdo->prepare("UPDATE users SET role='admin' WHERE id=?")->execute([$id]);
                flash('success', 'Đã cập nhật vai trò tài khoản.');
            }
            redirect('index.php?page=admin');
        }

        if (isset($_POST['reset_password'])) {
            $id = (int) $_POST['id'];
            $password = $_POST['password'] ?? '';
            if (strlen($password) < 6) {
                flash('error', 'Mật khẩu mới tối thiểu 6 ký tự.');
            } else {
                $this->pdo->prepare('UPDATE users SET password=? WHERE id=?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
                flash('success', 'Đã đặt lại mật khẩu tài khoản.');
            }
            redirect('index.php?page=admin');
        }

        if (isset($_POST['delete_user'])) {
            $id = (int) $_POST['id'];
            if ($id === $admin['id']) {
                flash('error', 'Không thể xóa tài khoản admin đang đăng nhập.');
            } else {
                $role = $this->pdo->prepare('SELECT role FROM users WHERE id=?');
                $role->execute([$id]);
                $userRole = $role->fetchColumn();
                $adminCount = (int) $this->pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
                if ($userRole === 'admin' && $adminCount <= 1) {
                    flash('error', 'Không thể xóa tài khoản admin cuối cùng.');
                } else {
                    $this->pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
                    flash('success', 'Đã xóa tài khoản và toàn bộ dữ liệu liên quan.');
                }
            }
            redirect('index.php?page=admin');
        }

        $users = $this->pdo->query(
            'SELECT id,full_name,username,email,role,status,created_at,last_login FROM users ORDER BY id DESC'
        )->fetchAll();
        $stats = [
            'users' => count($users),
            'transactions' => (int) $this->pdo->query('SELECT COUNT(*) FROM transactions')->fetchColumn(),
            'wallets' => (int) $this->pdo->query('SELECT COUNT(*) FROM wallets')->fetchColumn(),
            'total' => (float) $this->pdo->query('SELECT COALESCE(SUM(amount),0) FROM transactions')->fetchColumn()
        ];
        $this->layout('Quản trị hệ thống', 'quan_tri', compact('users', 'stats'));
    }
}
