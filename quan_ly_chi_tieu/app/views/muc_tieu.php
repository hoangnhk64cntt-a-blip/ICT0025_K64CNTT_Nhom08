<style>
/* ===== Modern Savings Goals Page with AJAX Quick Deposit ===== */
.gl-main-container {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: var(--shadow);
}
.gl-container-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
}
.gl-container-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #142b25;
}
.gl-btn-add {
    height: 40px;
    padding: 0 20px;
    border-radius: 11px;
    background: #2e5949;
    color: #fff;
    border: 0;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    box-shadow: 0 6px 14px rgba(46, 89, 73, 0.18);
    transition: background 0.15s ease;
}
.gl-btn-add:hover { background: #1d3f33; }

/* 3-Column Goals Grid */
.gl-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}
.gl-item-card {
    background: #fff;
    border: 1px solid #e8ede9;
    border-radius: 18px;
    padding: 20px 22px;
    box-shadow: 0 4px 16px rgba(20, 48, 38, 0.04);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.gl-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(20, 48, 38, 0.08);
}
.gl-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 14px;
}
.gl-goal-title {
    font-size: 15.5px;
    font-weight: 800;
    color: #142b25;
    margin: 0 0 4px;
}
.gl-goal-due {
    font-size: 11.5px;
    color: #7b8881;
    margin: 0;
}
.gl-card-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}
.gl-card-actions form { margin: 0; }
.gl-icon-btn {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    border: 1px solid #e8ede9;
    background: #f8faf9;
    color: #4a6358;
    display: grid;
    place-items: center;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.15s ease;
}
.gl-icon-btn:hover {
    background: #2e5949;
    color: #fff;
    border-color: #2e5949;
}
.gl-icon-btn.del:hover {
    background: #d9534f;
    color: #fff;
    border-color: #d9534f;
}

.gl-amount-saved {
    font-size: 20px;
    font-weight: 800;
    color: #142b25;
    margin: 0 0 4px;
    letter-spacing: -0.3px;
}
.gl-amount-target {
    font-size: 11.5px;
    color: #7b8881;
    margin-bottom: 16px;
}

/* Progress Bar */
.gl-progress-track {
    width: 100%;
    height: 8px;
    border-radius: 999px;
    background: #eef2ef;
    overflow: hidden;
    margin-bottom: 8px;
}
.gl-progress-fill {
    height: 100%;
    border-radius: 999px;
    transition: width 0.35s ease;
}
.gl-card-foot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11.5px;
    font-weight: 700;
    color: #34423b;
}
.gl-quick-btn {
    padding: 5px 11px;
    border-radius: 8px;
    border: 1px solid #d5e2db;
    background: #f2f7f4;
    color: #1f5440;
    font-size: 11.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.15s ease;
}
.gl-quick-btn:hover {
    background: #2e5949;
    color: #fff;
    border-color: #2e5949;
}

/* AJAX Toast Notification */
.ajax-toast {
    position: fixed;
    bottom: 22px;
    right: 22px;
    background: #143d2f;
    color: #fff;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    z-index: 1200;
    display: none;
}
.ajax-toast.error { background: #b53d3e; }

/* Modal Popup */
.gl-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 35, 28, 0.45);
    backdrop-filter: blur(3px);
    display: none;
    place-items: center;
    z-index: 999;
    padding: 16px;
}
.gl-modal-backdrop.open { display: grid; }
.gl-modal-box {
    background: #fff;
    width: min(100%, 480px);
    border-radius: 22px;
    padding: 24px 26px;
    box-shadow: 0 24px 60px rgba(10, 35, 25, 0.25);
    animation: glPop 0.18s ease-out;
}
@keyframes glPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.gl-modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.gl-modal-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #142b25;
}
.gl-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid #e5ebe6;
    background: #f8faf9;
    cursor: pointer;
    font-size: 14px;
    display: grid;
    place-items: center;
    text-decoration: none;
    color: #34423b;
}
.gl-modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.gl-modal-grid .span-2 { grid-column: span 2; }
.gl-color-box {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #dfe6e1;
    border-radius: 12px;
    padding: 5px 10px;
    height: 42px;
    background: #fff;
}
.gl-color-box input[type="color"] {
    width: 34px;
    height: 28px;
    padding: 0;
    border: 0;
    border-radius: 7px;
    cursor: pointer;
    background: transparent;
}
.gl-modal-footer {
    grid-column: span 2;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 8px;
}

@media (max-width: 1050px) { .gl-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 680px) {
    .gl-cards-grid { grid-template-columns: 1fr; }
    .gl-modal-grid { grid-template-columns: 1fr; }
    .gl-modal-grid .span-2, .gl-modal-footer { grid-column: auto; }
}
</style>

<!-- Khu vực chính chứa toàn bộ danh sách mục tiêu -->
<div class="gl-main-container">
    <!-- Tiêu đề khu vực và nút mở form thêm mục tiêu -->
    <div class="gl-container-head">
        <h3>Mục tiêu cá nhân</h3>
        <button type="button" class="gl-btn-add" onclick="openGlModal()">＋ Thêm mục tiêu</button>
    </div>

    <!-- Lưới hiển thị các thẻ mục tiêu -->
    <div class="gl-cards-grid">
        <?php
        // Duyệt từng mục tiêu được Controller truy vấn từ cơ sở dữ liệu
        ?>
        <?php foreach ($goals as $g):
            // Chuyển số tiền mục tiêu sang kiểu số thực
            $target = (float)$g['target_amount'];

            // Chuyển số tiền đã tiết kiệm sang kiểu số thực
            $saved  = (float)$g['saved_amount'];

            // Tính phần trăm đã đạt được
            $pct    = $target > 0 ? round(($saved / $target) * 100) : 0;

            // Giới hạn chiều rộng thanh tiến độ trong khoảng 0 đến 100%
            $barWidth = min(100, max(0, $pct));

            // Lấy màu thanh tiến độ, dùng màu mặc định nếu không chọn màu
            $barColor = e($g['color'] ?: '#6e9fb5');

            // Tạo nhãn ngày hạn: nếu có ngày thì chuyển sang định dạng Việt Nam
            $dueLabel = !empty($g['due_date']) ? 'Hạn ' . date('d/m/Y', strtotime($g['due_date'])) : 'Không giới hạn ngày';
        ?>
            <!-- Thẻ mục tiêu; id dùng để JavaScript cập nhật khi nạp tiền AJAX -->
            <div class="gl-item-card" id="goal-card-<?= $g['id'] ?>">
                <div class="gl-card-top">
                    <div>
                        <!-- Hiển thị tên mục tiêu đã được mã hóa HTML -->
                        <h4 class="gl-goal-title"><?= e($g['name']) ?></h4>
                        <!-- Hiển thị ngày hạn hoặc thông báo không giới hạn -->
                        <p class="gl-goal-due"><?= $dueLabel ?></p>
                    </div>

                    <!-- Khu vực nút sửa và xóa mục tiêu -->
                    <div class="gl-card-actions">
                        <!-- Liên kết sửa sẽ gửi id mục tiêu qua tham số edit -->
                        <a class="gl-icon-btn" href="index.php?page=goals&edit=<?= $g['id'] ?>" title="Sửa mục tiêu">✎</a>

                        <!-- Form xóa mục tiêu bằng phương thức POST -->
                        <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa mục tiêu này?')">
                            <!-- CSRF token giúp bảo vệ form khỏi yêu cầu giả mạo -->
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

                            <!-- Gửi id mục tiêu cần xóa -->
                            <input type="hidden" name="id" value="<?= $g['id'] ?>">

                            <!-- name=delete_goal được Controller kiểm tra để thực hiện xóa -->
                            <button class="gl-icon-btn del" name="delete_goal" value="1" title="Xóa mục tiêu">🗑</button>
                        </form>
                    </div>
                </div>

                <!-- Số tiền đã tiết kiệm -->
                <div class="gl-amount-saved" id="goal-saved-<?= $g['id'] ?>"><?= money($saved) ?></div>

                <!-- Số tiền mục tiêu -->
                <div class="gl-amount-target">Mục tiêu <?= money($target) ?></div>

                <!-- Thanh nền của phần trăm tiến độ -->
                <div class="gl-progress-track">
                    <!-- Thay đổi width và background bằng JavaScript hoặc dữ liệu PHP -->
                    <div class="gl-progress-fill" id="goal-bar-<?= $g['id'] ?>" style="width: <?= $barWidth ?>%; background: <?= $barColor ?>;"></div>
                </div>

                <div class="gl-card-foot">
                    <!-- Mở modal nạp tiền nhanh và truyền id cùng tên mục tiêu -->
                    <button type="button" class="gl-quick-btn" onclick="openQuickSaveModal(<?= $g['id'] ?>, <?= json_encode($g['name'], JSON_UNESCAPED_UNICODE) ?>)">
                        ＋ Nạp thêm
                    </button>

                    <!-- Phần trăm tiến độ -->
                    <span id="goal-pct-<?= $g['id'] ?>"><?= $pct ?>%</span>
                </div>
            </div>
        <?php endforeach; ?>

        <?php
        // !$goals đúng khi không có mục tiêu nào trong mảng
        // $goals là mảng rỗng thì hiển thị giao diện chưa có dữ liệu
        ?>
        <?php if (!$goals): ?>
            <div class="empty" style="grid-column: 1 / -1;">Chưa có mục tiêu tiết kiệm nào. Hãy nhấn "+ Thêm mục tiêu" để tạo mới.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal AJAX Nạp thêm tiền tiết kiệm -->
<!-- Nền modal đóng lại khi người dùng bấm ra vùng ngoài -->
<div class="gl-modal-backdrop" id="quickSaveModal" onclick="if(event.target===this) closeQuickSaveModal()">
    <div class="gl-modal-box" style="max-width: 400px;">
        <div class="gl-modal-head">
            <h3>Nạp thêm tiền tiết kiệm</h3>
            <!-- Nút đóng modal -->
            <button type="button" class="gl-modal-close" onclick="closeQuickSaveModal()">✕</button>
        </div>

        <!-- Form gửi dữ liệu nạp tiền qua fetch/AJAX -->
        <form id="quickSaveForm" style="display:grid; gap:14px;">
            <!-- CSRF token được gửi kèm để xác thực phiên làm việc -->
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <!-- Cho Controller biết đây là yêu cầu nạp tiền nhanh -->
            <input type="hidden" name="ajax_action" value="quick_save_goal">

            <!-- id mục tiêu được JavaScript điền vào ô này -->
            <input type="hidden" name="goal_id" id="qsGoalId">

            <div>
                <label>Mục tiêu</label>
                <!-- disabled nghĩa là ô này chỉ để xem, không gửi dữ liệu -->
                <input type="text" id="qsGoalName" disabled style="background:#f5f7f6; font-weight:700;">
            </div>

            <div>
                <label>Số tiền nạp thêm (VNĐ)</label>
                <!-- number chỉ nhận số; min=1 không cho nhập số nhỏ hơn 1 -->
                <input type="number" name="add_amount" id="qsAddAmount" min="1" step="1" required placeholder="Ví dụ: 500000">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:4px;">
                <button type="button" class="btn btn-light" onclick="closeQuickSaveModal()">Hủy</button>
                <!-- Nút gửi form và id dùng để JavaScript đổi trạng thái đang lưu -->
                <button type="submit" class="btn btn-primary" id="qsSubmitBtn">✓ Xác nhận nạp</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Popup Thêm / Sửa mục tiêu -->
<!-- Nếu $edit có dữ liệu thì mở modal ở chế độ chỉnh sửa -->
<div class="gl-modal-backdrop <?= $edit ? 'open' : '' ?>" id="glModal" onclick="if(event.target===this) closeGlModal()">
    <div class="gl-modal-box">
        <div class="gl-modal-head">
            <!-- Tựa đề thay đổi tùy trạng thái thêm mới hoặc chỉnh sửa -->
            <h3><?= $edit ? 'Chỉnh sửa mục tiêu' : 'Thêm mục tiêu mới' ?></h3>

            <?php if ($edit): ?>
                <!-- Khi đang sửa, nút đóng sẽ xóa tham số edit khỏi URL -->
                <a href="index.php?page=goals" class="gl-modal-close">✕</a>
            <?php else: ?>
                <!-- Khi thêm mới, nút đóng chỉ ẩn modal bằng JavaScript -->
                <button type="button" class="gl-modal-close" onclick="closeGlModal()">✕</button>
            <?php endif; ?>
        </div>

        <!-- Form thêm hoặc cập nhật mục tiêu -->
        <form method="post" class="gl-modal-grid">
            <!-- CSRF token bảo vệ form POST -->
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <!-- id rỗng khi thêm mới; có id khi chỉnh sửa -->
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

            <div class="span-2">
                <label>Tên mục tiêu</label>
                <!-- required bắt buộc nhập; value lấy dữ liệu cũ nếu đang sửa -->
                <input name="name" required placeholder="Ví dụ: Du lịch cuối năm, Quỹ dự phòng, Mua laptop..." value="<?= e($edit['name'] ?? '') ?>">
            </div>

            <div>
                <label>Số tiền đã tiết kiệm (VNĐ)</label>
                <!-- min=0 không cho nhập số âm -->
                <input type="number" name="saved_amount" min="0" step="1" value="<?= e($edit['saved_amount'] ?? '0') ?>" placeholder="0">
            </div>

            <div>
                <label>Số tiền mục tiêu (VNĐ)</label>
                <!-- min=1 bắt buộc mục tiêu lớn hơn 0 -->
                <input type="number" name="target_amount" min="1" step="1" required value="<?= e($edit['target_amount'] ?? '') ?>" placeholder="Ví dụ: 15000000">
            </div>

            <div>
                <label>Ngày hoàn thành (Hạn)</label>
                <!-- Ô nhập ngày của trình duyệt -->
                <input type="date" name="due_date" value="<?= e($edit['due_date'] ?? '') ?>">
            </div>

            <div>
                <label>Màu thanh tiến độ</label>
                <div class="gl-color-box">
                    <!-- Cho người dùng chọn màu bằng bộ chọn màu -->
                    <input type="color" name="color" value="<?= e($edit['color'] ?? '#6e9fb5') ?>">
                    <span class="muted" style="font-size:12px;">Chọn màu</span>
                </div>
            </div>

            <div class="gl-modal-footer">
                <?php if ($edit): ?>
                    <!-- Khi sửa mục tiêu, liên kết đóng quay lại danh sách -->
                    <a href="index.php?page=goals" class="btn btn-light">Đóng</a>
                <?php else: ?>
                    <!-- Khi thêm mục tiêu, nút đóng chỉ ẩn modal -->
                    <button type="button" class="btn btn-light" onclick="closeGlModal()">Đóng</button>
                <?php endif; ?>

                <!-- name=save_goal báo cho Controller biết form đang lưu mục tiêu -->
                <button class="btn btn-primary" name="save_goal" value="1">✓ Lưu mục tiêu</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast dùng để hiển thị thông báo ngắn sau khi nạp tiền AJAX -->
<div class="ajax-toast" id="ajaxToast"></div>

<script>
// Hiển thị thông báo popup; isError=true sẽ đổi sang kiểu báo lỗi
function showToast(msg, isError = false) {
    const t = document.getElementById('ajaxToast');
    t.textContent = msg;
    t.className = 'ajax-toast' + (isError ? ' error' : '');
    t.style.display = 'block';

    // Tự động ẩn thông báo sau 3200 mili giây
    setTimeout(() => { t.style.display = 'none'; }, 3200);
}

// Mở modal nạp tiền nhanh và điền id, tên mục tiêu vào form
function openQuickSaveModal(id, name) {
    document.getElementById('qsGoalId').value = id;
    document.getElementById('qsGoalName').value = name;
    document.getElementById('qsAddAmount').value = '';
    document.getElementById('quickSaveModal').classList.add('open');

    // Chờ 50ms để modal mở rồi focus vào ô nhập số tiền
    setTimeout(() => document.getElementById('qsAddAmount').focus(), 50);
}

// Đóng modal nạp tiền nhanh
function closeQuickSaveModal() {
    document.getElementById('quickSaveModal').classList.remove('open');
}

// Gửi yêu cầu AJAX bằng fetch() mà không tải lại trang
document.getElementById('quickSaveForm')?.addEventListener('submit', async (e) => {
    // Ngăn trình duyệt gửi form theo cách mặc định và tải lại trang
    e.preventDefault();

    // Tham chiếu nút gửi để chặn người dùng gửi nhiều lần
    const btn = document.getElementById('qsSubmitBtn');

    // Lấy id mục tiêu đang được nạp
    const goalId = document.getElementById('qsGoalId').value;

    // Khoá nút và đổi văn bản trong lúc gửi dữ liệu
    btn.disabled = true;
    btn.textContent = 'Đang lưu...';

    try {
        // FormData lấy toàn bộ dữ liệu trong form, gồm CSRF và ajax_action
        const formData = new FormData(e.target);

        // Gửi yêu cầu POST đến Controller mục tiêu
        const res = await fetch('index.php?page=goals', {
            method: 'POST',
            body: formData
        });

        // Chuyển phản hồi JSON từ server thành object JavaScript
        const data = await res.json();

        if (data.ok) {
            // Cập nhật số tiền đã tiết kiệm trên thẻ mục tiêu
            document.getElementById('goal-saved-' + goalId).textContent = data.saved_formatted;

            // Cập nhật phần trăm tiến độ
            document.getElementById('goal-pct-' + goalId).textContent = data.pct + '%';

            // Cập nhật chiều rộng thanh tiến độ
            document.getElementById('goal-bar-' + goalId).style.width = data.bar_width + '%';

            // Đóng modal và hiện thông báo thành công
            closeQuickSaveModal();
            showToast(data.message);
        } else {
            // Hiển thị thông báo lỗi do server trả về
            showToast(data.message || 'Có lỗi xảy ra.', true);
        }
    } catch (err) {
        // Hiển thị lỗi khi không kết nối được máy chủ hoặc JSON không hợp lệ
        showToast('Không thể kết nối máy chủ.', true);
    } finally {
        // Luôn mở lại nút sau khi xử lý kết thúc
        btn.disabled = false;
        btn.textContent = '✓ Xác nhận nạp';
    }
});

// Mở modal thêm mục tiêu bằng cách thêm class open
function openGlModal() { document.getElementById('glModal').classList.add('open'); }

// Đóng modal thêm hoặc sửa tùy trạng thái trang
function closeGlModal() {
    <?php if ($edit): ?>
        // Khi đang sửa: chuyển về trang danh sách để thoát chế độ edit
        window.location.href = 'index.php?page=goals';
    <?php else: ?>
        // Khi đang thêm: chỉ xóa class open để ẩn modal
        document.getElementById('glModal').classList.remove('open');
    <?php endif; ?>
}
</script>