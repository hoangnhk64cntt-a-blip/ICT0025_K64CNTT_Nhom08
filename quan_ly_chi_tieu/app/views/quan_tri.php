<div class="stats-grid">
    <div class="stat-card"><small>NGƯỜI DÙNG</small><strong><?= $stats['users'] ?></strong></div>
    <div class="stat-card"><small>GIAO DỊCH</small><strong><?= $stats['transactions'] ?></strong></div>
    <div class="stat-card"><small>VÍ TIỀN</small><strong><?= $stats['wallets'] ?></strong></div>
    <div class="stat-card"><small>TỔNG DÒNG TIỀN</small><strong><?= money($stats['total']) ?></strong></div>
</div>

<div class="panel">
    <h3>Tạo tài khoản mới</h3>
    <form method="post" class="form-grid" style="margin-top:18px">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
        <div>
            <label>Họ tên</label>
            <input name="full_name" required>
        </div>
        <div>
            <label>Tên đăng nhập</label>
            <input name="username" required>
        </div>
        <div>
            <label>Email</label>
            <input name="email" type="email" required>
        </div>
        <div>
            <label>Mật khẩu</label>
            <input name="password" type="password" minlength="6" required>
        </div>
        <div>
            <label>Vai trò</label>
            <select name="role">
                <option value="user">Người dùng</option>
                <option value="admin">Quản trị viên</option>
            </select>
        </div>
        <div class="align-end">
            <button class="btn btn-primary" name="create_user" value="1">Tạo tài khoản</button>
        </div>
    </form>
</div>

<div class="panel">
    <div class="panel-head">
        <h3>Quản lý người dùng</h3>
        <span class="pill"><?= $stats['users'] ?> tài khoản</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Họ tên</th><th>Email</th><th>Vai trò</th><th>Trạng thái</th>
                    <th>Ngày tạo</th><th>Đăng nhập gần nhất</th><th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><b><?= e($u['full_name']) ?></b><small class="subline"><?= e($u['username']) ?></small></td>
                    <td><?= e($u['email']) ?></td>
                    <td>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <select name="role" style="width:110px">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>Người dùng</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                            <button name="change_role" value="1" class="text-action">Lưu</button>
                        </form>
                    </td>
                    <td><span class="status <?= $u['status'] === 'active' ? 'active' : 'locked' ?>"><?= $u['status'] === 'active' ? 'Hoạt động' : 'Đã khóa' ?></span></td>
                    <td><?= e($u['created_at']) ?></td>
                    <td><?= e($u['last_login'] ?? 'Chưa đăng nhập') ?></td>
                    <td>
                        <div class="actions">
                            <form method="post">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button name="toggle_user" value="1" class="text-action"><?= $u['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?></button>
                            </form>
                            <form method="post" class="inline-form">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <input name="password" type="password" minlength="6" placeholder="Mật khẩu mới" required style="width:130px">
                                <button name="reset_password" value="1" class="text-action">Đặt lại</button>
                            </form>
                            <form method="post" onsubmit="return confirm('Xóa tài khoản và toàn bộ dữ liệu liên quan?')">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button name="delete_user" value="1" class="text-action danger-text">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>