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
        <?php foreach ($goals as $g):
            $target = (float)$g['target_amount'];
            $saved  = (float)$g['saved_amount'];
            $pct    = $target > 0 ? round(($saved / $target) * 100) : 0;
            $barWidth = min(100, max(0, $pct));
            $barColor = e($g['color'] ?: '#6e9fb5');
            $dueLabel = !empty($g['due_date']) ? 'Hạn ' . date('d/m/Y', strtotime($g['due_date'])) : 'Không giới hạn ngày';
        ?>
            <!-- Thẻ mục tiêu; id dùng để JavaScript cập nhật khi nạp tiền AJAX -->
            <div class="gl-item-card" id="goal-card-<?= (int)$g['id'] ?>">
                <div class="gl-card-top">
                    <div>
                        <h4 class="gl-goal-title"><?= e($g['name']) ?></h4>
                        <p class="gl-goal-due"><?= $dueLabel ?></p>
                    </div>

                    <!-- Khu vực nút sửa và xóa mục tiêu -->
                    <div class="gl-card-actions">
                        <a class="gl-icon-btn" href="index.php?page=goals&edit=<?= (int)$g['id'] ?>" title="Sửa mục tiêu">✎</a>

                        <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa mục tiêu này?')">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= (int)$g['id'] ?>">
                            <button class="gl-icon-btn del" name="delete_goal" value="1" title="Xóa mục tiêu">🗑</button>
                        </form>
                    </div>
                </div>

                <!-- Số tiền đã tiết kiệm -->
                <div class="gl-amount-saved" id="goal-saved-<?= (int)$g['id'] ?>"><?= money($saved) ?></div>

                <!-- Số tiền mục tiêu -->
                <div class="gl-amount-target">Mục tiêu <?= money($target) ?></div>

                <!-- Thanh nền của phần trăm tiến độ -->
                <div class="gl-progress-track">
                    <div class="gl-progress-fill" id="goal-bar-<?= (int)$g['id'] ?>" style="width: <?= $barWidth ?>%; background: <?= $barColor ?>;"></div>
                </div>

                <div class="gl-card-foot">
                    <!-- Dùng data-id và data-name để tránh lỗi dấu ngoặc kép trong onclick -->
                    <button type="button"
                            class="gl-quick-btn"
                            data-id="<?= (int)$g['id'] ?>"
                            data-name="<?= e($g['name']) ?>"
                            onclick="openQuickSaveModal(this.dataset.id, this.dataset.name)">
                        ＋ Nạp thêm
                    </button>

                    <!-- Phần trăm tiến độ -->
                    <span id="goal-pct-<?= (int)$g['id'] ?>"><?= $pct ?>%</span>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$goals): ?>
            <div class="empty" style="grid-column: 1 / -1;">Chưa có mục tiêu tiết kiệm nào. Hãy nhấn "+ Thêm mục tiêu" để tạo mới.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal AJAX Nạp thêm tiền tiết kiệm -->
<div class="gl-modal-backdrop" id="quickSaveModal" onclick="if(event.target===this) closeQuickSaveModal()">
    <div class="gl-modal-box" style="max-width: 400px;">
        <div class="gl-modal-head">
            <h3>Nạp thêm tiền tiết kiệm</h3>
            <button type="button" class="gl-modal-close" onclick="closeQuickSaveModal()">✕</button>
        </div>

        <form id="quickSaveForm" style="display:grid; gap:14px;">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="ajax_action" value="quick_save_goal">
            <input type="hidden" name="goal_id" id="qsGoalId">

            <div>
                <label>Mục tiêu</label>
                <input type="text" id="qsGoalName" disabled style="background:#f5f7f6; font-weight:700;">
            </div>

            <div>
                <label>Số tiền nạp thêm (VNĐ)</label>
                <input type="number" name="add_amount" id="qsAddAmount" min="1" step="1" required placeholder="Ví dụ: 500000">
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:4px;">
                <button type="button" class="btn btn-light" onclick="closeQuickSaveModal()">Hủy</button>
                <button type="submit" class="btn btn-primary" id="qsSubmitBtn">✓ Xác nhận nạp</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Popup Thêm / Sửa mục tiêu -->
<div class="gl-modal-backdrop <?= $edit ? 'open' : '' ?>" id="glModal" onclick="if(event.target===this) closeGlModal()">
    <div class="gl-modal-box">
        <div class="gl-modal-head">
            <h3><?= $edit ? 'Chỉnh sửa mục tiêu' : 'Thêm mục tiêu mới' ?></h3>

            <?php if ($edit): ?>
                <a href="index.php?page=goals" class="gl-modal-close">✕</a>
            <?php else: ?>
                <button type="button" class="gl-modal-close" onclick="closeGlModal()">✕</button>
            <?php endif; ?>
        </div>

        <form method="post" class="gl-modal-grid">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

            <div class="span-2">
                <label>Tên mục tiêu</label>
                <input name="name" required placeholder="Ví dụ: Du lịch cuối năm, Quỹ dự phòng, Mua laptop..." value="<?= e($edit['name'] ?? '') ?>">
            </div>

            <div>
                <label>Số tiền đã tiết kiệm (VNĐ)</label>
                <input type="number" name="saved_amount" min="0" step="1" value="<?= e($edit['saved_amount'] ?? '0') ?>" placeholder="0">
            </div>

            <div>
                <label>Số tiền mục tiêu (VNĐ)</label>
                <input type="number" name="target_amount" min="1" step="1" required value="<?= e($edit['target_amount'] ?? '') ?>" placeholder="Ví dụ: 15000000">
            </div>

            <div>
                <label>Ngày hoàn thành (Hạn)</label>
                <input type="date" name="due_date" value="<?= e($edit['due_date'] ?? '') ?>">
            </div>

            <div>
                <label>Màu thanh tiến độ</label>
                <div class="gl-color-box">
                    <input type="color" name="color" value="<?= e($edit['color'] ?? '#6e9fb5') ?>">
                    <span class="muted" style="font-size:12px;">Chọn màu</span>
                </div>
            </div>

            <div class="gl-modal-footer">
                <?php if ($edit): ?>
                    <a href="index.php?page=goals" class="btn btn-light">Đóng</a>
                <?php else: ?>
                    <button type="button" class="btn btn-light" onclick="closeGlModal()">Đóng</button>
                <?php endif; ?>

                <button class="btn btn-primary" name="save_goal" value="1">✓ Lưu mục tiêu</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast dùng để hiển thị thông báo ngắn sau khi nạp tiền AJAX -->
<div class="ajax-toast" id="ajaxToast"></div>

<script>
function showToast(msg, isError = false) {
    const t = document.getElementById('ajaxToast');
    t.textContent = msg;
    t.className = 'ajax-toast' + (isError ? ' error' : '');
    t.style.display = 'block';
    setTimeout(() => { t.style.display = 'none'; }, 3200);
}

function openQuickSaveModal(id, name) {
    document.getElementById('qsGoalId').value = id;
    document.getElementById('qsGoalName').value = name;
    document.getElementById('qsAddAmount').value = '';
    document.getElementById('quickSaveModal').classList.add('open');
    setTimeout(() => document.getElementById('qsAddAmount').focus(), 50);
}

function closeQuickSaveModal() {
    document.getElementById('quickSaveModal').classList.remove('open');
}

document.getElementById('quickSaveForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = document.getElementById('qsSubmitBtn');
    const goalId = document.getElementById('qsGoalId').value;

    btn.disabled = true;
    btn.textContent = 'Đang lưu...';

    try {
        const formData = new FormData(e.target);
        const res = await fetch('index.php?page=goals', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.ok) {
            document.getElementById('goal-saved-' + goalId).textContent = data.saved_formatted;
            document.getElementById('goal-pct-' + goalId).textContent = data.pct + '%';
            document.getElementById('goal-bar-' + goalId).style.width = data.bar_width + '%';
            closeQuickSaveModal();
            showToast(data.message);
        } else {
            showToast(data.message || 'Có lỗi xảy ra.', true);
        }
    } catch (err) {
        showToast('Không thể kết nối máy chủ.', true);
    } finally {
        btn.disabled = false;
        btn.textContent = '✓ Xác nhận nạp';
    }
});

function openGlModal() { document.getElementById('glModal').classList.add('open'); }

function closeGlModal() {
    <?php if ($edit): ?>
        window.location.href = 'index.php?page=goals';
    <?php else: ?>
        document.getElementById('glModal').classList.remove('open');
    <?php endif; ?>
}
</script>
