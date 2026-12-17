<div class="two-col profile-layout">
    <div class="panel">
        <h3>Thông tin tài khoản</h3>
        <form method="post" class="form-grid">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <div>
                <label>Họ tên</label>
                <input name="full_name" value="<?= e($user['full_name']) ?>" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= e($user['email']) ?>" required>
            </div>
            <div class="span-2">
                <h3>Đổi mật khẩu</h3>
            </div>
            <div class="span-2">
                <label>Mật khẩu hiện tại</label>
                <div class="password-wrap">
                    <input id="current_password" type="password" name="current_password" placeholder="Nhập mật khẩu hiện tại">
                    <button type="button" class="show-pass" data-toggle="current_password">Hiện</button>
                </div>
            </div>
            <div class="span-2">
                <label>Mật khẩu mới</label>
                <div class="password-wrap">
                    <input id="new_password" type="password" name="new_password" minlength="6" placeholder="Để trống nếu không muốn đổi">
                    <button type="button" class="show-pass" data-toggle="new_password">Hiện</button>
                </div>
            </div>
            <div class="span-2">
                <button class="btn btn-primary" name="save_profile" value="1">Lưu thông tin</button>
            </div>
        </form>
    </div>

    <div class="panel">
        <h3>Cá nhân hóa</h3>
        <div class="info-tile">
            <b>Danh mục riêng</b>
            <p>Mỗi tài khoản có danh mục, ví, ngân sách và giao dịch tách biệt.</p>
        </div>
        <div class="info-tile">
            <b>Báo cáo riêng</b>
            <p>Báo cáo lấy dữ liệu thực theo tháng của tài khoản hiện tại.</p>
        </div>
        <div class="info-tile">
            <b>Trạng thái tài khoản</b>
            <p><span class="status active">Đang hoạt động</span></p>
        </div>
    </div>
</div>