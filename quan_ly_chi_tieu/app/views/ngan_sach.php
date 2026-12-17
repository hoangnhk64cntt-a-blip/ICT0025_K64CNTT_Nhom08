<?php
// Ánh xạ màu thực tế của từng danh mục từ cơ sở dữ liệu
$catMeta = [];
foreach ($categories as $c) {
    $catMeta[$c['id']] = ['color' => $c['color'] ?: '#4c9b7a'];
}

// Chuyển đổi tháng YYYY-MM sang tên tiếng Việt (ví dụ: Tháng Mười Hai 2026)
function formatVnMonthLabel($ym) {
    $vnMonths = [
        '01' => 'Một', '02' => 'Hai', '03' => 'Ba', '04' => 'Tư',
        '05' => 'Năm', '06' => 'Sáu', '07' => 'Bảy', '08' => 'Tám',
        '09' => 'Chín', '10' => 'Mười', '11' => 'Mười Một', '12' => 'Mười Hai'
    ];
    $parts = explode('-', $ym);
    if (count($parts) === 2 && isset($vnMonths[$parts[1]])) {
        return 'Tháng ' . $vnMonths[$parts[1]] . ' ' . $parts[0];
    }
    return $ym;
}
$currentMonthLabel = formatVnMonthLabel($month ?? date('Y-m'));
?>

<style>
/* ===== Modern Budget Page (Exact Match to Reference Screenshot) ===== */
.bg-filter-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 18px 22px;
    box-shadow: var(--shadow);
    margin-bottom: 22px;
}
.bg-filter-grid {
    display: grid;
    grid-template-columns: 1.35fr 1fr 1fr;
    gap: 16px;
    align-items: end;
}
.bg-filter-card label {
    font-size: 11.5px;
    font-weight: 700;
    color: #59665f;
    margin-bottom: 6px;
    display: block;
}
.bg-month-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.bg-month-wrap input {
    width: 100%;
    height: 42px;
    border-radius: 11px;
    font-size: 13px;
    padding: 8px 36px 8px 14px;
}
.bg-month-icon {
    position: absolute;
    right: 12px;
    font-size: 14px;
    color: #59665f;
    pointer-events: none;
}
.bg-btn-view {
    width: 100%;
    height: 42px;
    border-radius: 11px;
    background: #fff;
    color: #162e27;
    border: 1px solid #cfd8d2;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: background 0.15s ease;
}
.bg-btn-view:hover { background: #f4f7f5; }
.bg-btn-add {
    width: 100%;
    height: 42px;
    border-radius: 11px;
    background: #3d6254;
    color: #fff;
    border: 0;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    transition: background 0.15s ease;
}
.bg-btn-add:hover { background: #29483c; }

/* 3-Column Budget Cards Grid */
.bg-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}
.bg-item-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 20px 22px;
    box-shadow: var(--shadow);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.bg-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 26px rgba(20, 48, 38, 0.08);
}
.bg-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}
.bg-cat-title {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #34423b;
}
.bg-cat-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex: none;
}
.bg-card-actions {
    display: flex;
    align-items: center;
    gap: 6px;
}
.bg-card-actions form { margin: 0; }
.bg-icon-btn {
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
.bg-icon-btn:hover {
    background: #2e5949;
    color: #fff;
    border-color: #2e5949;
}
.bg-icon-btn.del:hover {
    background: #d9534f;
    color: #fff;
    border-color: #d9534f;
}

.bg-amount-main {
    font-size: 20px;
    font-weight: 800;
    color: #142b25;
    margin: 2px 0 4px;
    letter-spacing: -0.3px;
}
.bg-amount-sub {
    font-size: 11.5px;
    color: #7b8881;
    margin-bottom: 16px;
}

/* Progress Bar */
.bg-progress-track {
    width: 100%;
    height: 8px;
    border-radius: 999px;
    background: #eef2ef;
    overflow: hidden;
    margin-bottom: 10px;
}
.bg-progress-fill {
    height: 100%;
    border-radius: 999px;
    transition: width 0.35s ease;
}
.bg-card-foot {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 11px;
    font-weight: 700;
}
.bg-status-ok { color: #59665f; }
.bg-status-over { color: #c95a5b; }
.bg-pct-text { color: #34423b; }

/* Modal Popup */
.bg-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 35, 28, 0.45);
    backdrop-filter: blur(3px);
    display: none;
    place-items: center;
    z-index: 999;
    padding: 16px;
}
.bg-modal-backdrop.open { display: grid; }
.bg-modal-box {
    background: #fff;
    width: min(100%, 460px);
    border-radius: 22px;
    padding: 24px 26px;
    box-shadow: 0 24px 60px rgba(10, 35, 25, 0.25);
    animation: bgPop 0.18s ease-out;
}
@keyframes bgPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.bg-modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.bg-modal-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #142b25;
}
.bg-modal-close {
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
.bg-modal-form { display: grid; gap: 14px; }
.bg-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 8px;
}

@media (max-width: 1050px) { .bg-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 720px) {
    .bg-filter-grid { grid-template-columns: 1fr; }
    .bg-cards-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Thanh chọn tháng + nút Xem + nút + Thêm ngân sách -->
<div class="bg-filter-card">
    <form method="get" class="bg-filter-grid" id="budgetFilterForm">
        <input type="hidden" name="page" value="budgets">

        <div>
            <label>Tháng</label>
            <div class="bg-month-wrap">
                <input type="text" name="month" id="budgetMonthInput"
                       value="<?= e($currentMonthLabel) ?>"
                       data-ym="<?= e($month) ?>"
                       onfocus="openNativeMonth(this)" onblur="closeNativeMonth(this)">
                <span class="bg-month-icon">📅</span>
            </div>
        </div>

        <div>
            <button type="submit" class="bg-btn-view">▼ Xem</button>
        </div>

        <div>
            <button type="button" class="bg-btn-add" onclick="openBgModal()">＋ Thêm ngân sách</button>
        </div>
    </form>
</div>

<!-- Danh sách thẻ ngân sách 3 cột -->
<div class="bg-cards-grid">
    <?php foreach ($budgets as $b):
        $limit = (float)$b['limit_amount'];
        $spent = (float)$b['spent'];
        $pct   = $limit > 0 ? round(($spent / $limit) * 100) : 0;
        $barWidth = min(100, max(0, $pct));
        $isOver = $pct > 100;

        $catColor = $catMeta[$b['category_id']]['color'] ?? '#4c9b7a';
        $fillColor = $isOver ? '#d9534f' : $catColor;
    ?>
        <div class="bg-item-card">
            <div class="bg-card-top">
                <div class="bg-cat-title">
                    <span class="bg-cat-dot" style="background: <?= e($catColor) ?>"></span>
                    <span><?= e($b['category_name']) ?></span>
                </div>

                <div class="bg-card-actions">
                    <a class="bg-icon-btn" href="index.php?page=budgets&month=<?= urlencode($month) ?>&edit=<?= $b['id'] ?>" title="Sửa ngân sách">✎</a>
                    <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa ngân sách này?')">
                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <button class="bg-icon-btn del" name="delete_budget" value="1" title="Xóa ngân sách">🗑</button>
                    </form>
                </div>
            </div>

            <div class="bg-amount-main"><?= money($limit) ?></div>
            <div class="bg-amount-sub">Đã chi <?= money($spent) ?></div>

            <div class="bg-progress-track">
                <div class="bg-progress-fill" style="width: <?= $barWidth ?>%; background: <?= e($fillColor) ?>;"></div>
            </div>

            <div class="bg-card-foot">
                <span class="<?= $isOver ? 'bg-status-over' : 'bg-status-ok' ?>">
                    <?= $isOver ? 'Vượt ngân sách' : 'Trong giới hạn' ?>
                </span>
                <span class="bg-pct-text"><?= $pct ?>%</span>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (!$budgets): ?>
        <div class="bg-item-card" style="grid-column: 1 / -1; text-align:center; padding: 36px 20px;">
            <p class="muted" style="margin:0;">Chưa có ngân sách nào cho <b><?= e($currentMonthLabel) ?></b>. Nhấn <b>"+ Thêm ngân sách"</b> để thiết lập hạn mức chi tiêu.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Popup để thêm / chỉnh sửa ngân sách (tên trường month và limit_amount khớp với NganSachController.php) -->
<div class="bg-modal-backdrop <?= $edit ? 'open' : '' ?>" id="bgModal" onclick="if(event.target===this) closeBgModal()">
    <div class="bg-modal-box">
        <div class="bg-modal-head">
            <h3><?= $edit ? 'Chỉnh sửa ngân sách' : 'Thêm ngân sách mới' ?></h3>
            <?php if ($edit): ?>
                <a href="index.php?page=budgets&month=<?= urlencode($month) ?>" class="bg-modal-close">✕</a>
            <?php else: ?>
                <button type="button" class="bg-modal-close" onclick="closeBgModal()">✕</button>
            <?php endif; ?>
        </div>

        <form method="post" class="bg-modal-form">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

            <div>
                <label>Tháng áp dụng</label>
                <input type="month" name="month" required value="<?= e($edit['month'] ?? $month) ?>">
            </div>

            <div>
                <label>Danh mục chi tiêu</label>
                <select name="category_id" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Hạn mức chi tiêu (VNĐ)</label>
                <input type="number" name="limit_amount" min="1" step="1" required
                       value="<?= e($edit['limit_amount'] ?? '') ?>" placeholder="Ví dụ: 3500000">
            </div>

            <div class="bg-modal-footer">
                <?php if ($edit): ?>
                    <a href="index.php?page=budgets&month=<?= urlencode($month) ?>" class="btn btn-light">Đóng</a>
                <?php else: ?>
                    <button type="button" class="btn btn-light" onclick="closeBgModal()">Đóng</button>
                <?php endif; ?>
                <button class="btn btn-primary" name="save_budget" value="1">✓ Lưu ngân sách</button>
            </div>
        </form>
    </div>
</div>

<script>
const vnMonthNames = {
    '01': 'Một', '02': 'Hai', '03': 'Ba', '04': 'Tư',
    '05': 'Năm', '06': 'Sáu', '07': 'Bảy', '08': 'Tám',
    '09': 'Chín', '10': 'Mười', '11': 'Mười Một', '12': 'Mười Hai'
};

function openNativeMonth(el) {
    const icon = el.nextElementSibling;
    if (icon) icon.style.display = 'none';
    const ym = el.dataset.ym || '<?= e($month) ?>';
    el.type = 'month';
    el.value = ym;
}

function closeNativeMonth(el) {
    const icon = el.nextElementSibling;
    if (el.type === 'month' && el.value) {
        el.dataset.ym = el.value;
        const parts = el.value.split('-');
        el.type = 'text';
        if (parts.length === 2 && vnMonthNames[parts[1]]) {
            el.value = `Tháng ${vnMonthNames[parts[1]]} ${parts[0]}`;
        }
        if (icon) icon.style.display = 'inline';
    }
}

document.getElementById('budgetFilterForm')?.addEventListener('submit', () => {
    const el = document.getElementById('budgetMonthInput');
    if (el && el.type === 'text') {
        el.value = el.dataset.ym || '<?= e($month) ?>';
    }
});

function openBgModal() {
    document.getElementById('bgModal').classList.add('open');
}
function closeBgModal() {
    <?php if ($edit): ?>
        window.location.href = 'index.php?page=budgets&month=<?= urlencode($month) ?>';
    <?php else: ?>
        document.getElementById('bgModal').classList.remove('open');
    <?php endif; ?>
}
</script>