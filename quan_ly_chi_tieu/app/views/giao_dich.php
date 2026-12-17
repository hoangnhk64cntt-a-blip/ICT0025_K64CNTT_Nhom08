<?php
$catFilter = (int)($_GET['category'] ?? 0);
if ($catFilter > 0) {
    $transactions = array_values(array_filter($transactions, fn($t) => (int)$t['category_id'] === $catFilter));
}

$catMeta = [];
foreach ($categories as $c) {
    $catMeta[$c['id']] = ['color' => $c['color'] ?: '#4c9b7a'];
}

$chartItems = [];
foreach ($transactions as $t) {
    if (($t['type'] ?? '') !== 'expense') {
        continue;
    }
    $cName = $t['category_name'] ?: 'Khác';
    $cColor = $catMeta[$t['category_id']]['color'] ?? '#4c9b7a';

    if (!isset($chartItems[$cName])) {
        $chartItems[$cName] = [
            'label' => $cName,
            'total' => 0,
            'color' => $cColor
        ];
    }
    $chartItems[$cName]['total'] += (float)$t['amount'];
}

usort($chartItems, fn($a, $b) => $b['total'] <=> $a['total']);
$chartItems = array_slice($chartItems, 0, 8);

$chartLabels = array_column($chartItems, 'label');
$chartValues = array_column($chartItems, 'total');
$chartColors = array_column($chartItems, 'color');
?>

<style>
.tx-filter-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}
.tx-filter-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 12px;
    align-items: end;
}
.tx-filter-card label {
    font-size: 11px;
    font-weight: 700;
    color: #59665f;
    margin-bottom: 6px;
    display: block;
}
.tx-filter-card input,
.tx-filter-card select {
    height: 40px;
    border-radius: 11px;
    font-size: 12.5px;
    padding: 8px 12px;
}
.tx-date-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.tx-date-wrap input {
    width: 100%;
    padding-right: 32px;
}
.tx-date-icon {
    position: absolute;
    right: 11px;
    font-size: 13px;
    color: #59665f;
    pointer-events: none;
}
.tx-search-span {
    grid-column: span 2;
}
.tx-btn-filter {
    width: 100%;
    height: 40px;
    border-radius: 11px;
    background: #46685b;
    color: #fff;
    border: 0;
    font-weight: 700;
    font-size: 12.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.tx-btn-filter:hover { background: #335045; }
.tx-btn-add {
    width: 100%;
    height: 40px;
    border-radius: 11px;
    background: #3d6254;
    color: #fff;
    border: 0;
    font-weight: 700;
    font-size: 12.5px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}
.tx-btn-add:hover { background: #29483c; }

.tx-main-grid {
    display: grid;
    grid-template-columns: 2.2fr 1fr;
    gap: 18px;
    align-items: start;
}
.tx-panel {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 20px;
    box-shadow: var(--shadow);
}
.tx-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 14px;
}
.tx-panel-head h3 {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: #142b25;
}
.tx-panel-head p {
    margin: 3px 0 0;
    font-size: 11px;
    color: var(--muted);
}
.tx-count-badge {
    font-size: 11px;
    color: #7d8982;
    font-weight: 600;
}

.tx-table th {
    background: #f8faf8;
    font-size: 11px;
    color: #7b8881;
    padding: 11px 10px;
}
.tx-table td {
    padding: 12px 10px;
    font-size: 12.5px;
    vertical-align: middle;
}
.tx-code {
    font-weight: 700;
    color: #34423b;
    font-size: 12px;
}
.tx-cat-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: #2b3a34;
}
.tx-cat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex: none;
}
.tx-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    justify-content: flex-end;
}
.tx-actions form { margin: 0; }
.tx-icon-btn {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: 1px solid #e8ede9;
    background: #f8faf9;
    cursor: pointer;
    font-size: 13px;
    color: #527b69;
    display: grid;
    place-items: center;
    text-decoration: none;
}
.tx-icon-btn:hover { background: #eef4f0; }
.tx-icon-btn.del { color: #c96f70; }
.tx-icon-btn.del:hover { background: #fff0ef; }

.tx-chart-wrap {
    height: 270px;
    position: relative;
    margin-top: 8px;
}

.tx-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 35, 28, 0.45);
    backdrop-filter: blur(3px);
    display: none;
    place-items: center;
    z-index: 999;
    padding: 16px;
}
.tx-modal-backdrop.open {
    display: grid;
}
.tx-modal-box {
    background: #fff;
    width: min(100%, 540px);
    border-radius: 22px;
    padding: 24px 26px;
    box-shadow: 0 24px 60px rgba(10, 35, 25, 0.25);
    animation: modalPop 0.18s ease-out;
}
@keyframes modalPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.tx-modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.tx-modal-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
}
.tx-modal-close {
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
.tx-modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.tx-modal-grid .span-2 { grid-column: span 2; }

@media (max-width: 1150px) {
    .tx-filter-grid { grid-template-columns: repeat(3, 1fr); }
    .tx-main-grid { grid-template-columns: 1fr; }
}
@media (max-width: 680px) {
    .tx-filter-grid { grid-template-columns: 1fr 1fr; }
    .tx-search-span { grid-column: span 2; }
    .tx-modal-grid { grid-template-columns: 1fr; }
    .tx-modal-grid .span-2 { grid-column: auto; }
}
</style>

<div class="tx-filter-card">
    <form method="get" class="tx-filter-grid">
        <input type="hidden" name="page" value="transactions">

        <div>
            <label>Loại</label>
            <select name="type">
                <option value="">Tất cả</option>
                <option value="income" <?= $type === 'income' ? 'selected' : '' ?>>Thu nhập</option>
                <option value="expense" <?= $type === 'expense' ? 'selected' : '' ?>>Chi tiêu</option>
            </select>
        </div>

        <div>
            <label>Ví</label>
            <select name="wallet">
                <option value="0">Tất cả ví</option>
                <?php foreach ($wallets as $w): ?>
                    <option value="<?= $w['id'] ?>" <?= $wallet == $w['id'] ? 'selected' : '' ?>><?= e($w['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Danh mục</label>
            <select name="category">
                <option value="0">Tất cả</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $catFilter == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Từ ngày</label>
            <div class="tx-date-wrap">
                <input type="text" name="from" id="fromDateInput" value="<?= e($from) ?>" placeholder="dd/mm/yyyy"
                       onfocus="openNativeDate(this)" onblur="closeNativeDate(this)">
                <span class="tx-date-icon">📅</span>
            </div>
        </div>

        <div>
            <label>Đến ngày</label>
            <div class="tx-date-wrap">
                <input type="text" name="to" id="toDateInput" value="<?= e($to) ?>" placeholder="dd/mm/yyyy"
                       onfocus="openNativeDate(this)" onblur="closeNativeDate(this)">
                <span class="tx-date-icon">📅</span>
            </div>
        </div>

        <div>
            <button type="submit" class="tx-btn-filter">⌕ Lọc</button>
        </div>

        <div class="tx-search-span">
            <input name="q" value="<?= e($q) ?>" placeholder="Tìm nội dung, ghi chú...">
        </div>

        <div>
            <button type="button" class="tx-btn-add" onclick="openTxModal()">＋ Thêm mới</button>
        </div>

        <?php if ($type || $wallet || $catFilter || $from || $to || $q !== ''): ?>
            <div>
                <a href="index.php?page=transactions" style="font-size:12px; color:#527b69; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; height:40px;">↺ Xóa lọc</a>
            </div>
        <?php endif; ?>
    </form>
</div>

<div class="tx-main-grid">
    <div class="tx-panel">
        <div class="tx-panel-head">
            <h3>Danh sách giao dịch</h3>
            <span class="tx-count-badge"><?= count($transactions) ?> bản ghi</span>
        </div>

        <div class="table-wrap">
            <table class="tx-table">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Nội dung</th>
                        <th>Loại</th>
                        <th>Danh mục</th>
                        <th>Ví</th>
                        <th>Ngày</th>
                        <th class="align-right">Số tiền</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): 
                        $cColor = $catMeta[$t['category_id']]['color'] ?? '#4c9b7a';
                    ?>
                        <tr>
                            <td class="tx-code">GD<?= str_pad($t['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td>
                                <b><?= e($t['description'] ?: 'Giao dịch') ?></b>
                                <?php if ($t['note']): ?>
                                    <small class="subline"><?= e($t['note']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="tag <?= $t['type'] ?>">
                                    <?= $t['type'] === 'income' ? 'Thu nhập' : 'Chi tiêu' ?>
                                </span>
                            </td>
                            <td>
                                <span class="tx-cat-pill">
                                    <span class="tx-cat-dot" style="background: <?= e($cColor) ?>"></span>
                                    <?= e($t['category_name']) ?>
                                </span>
                            </td>
                            <td><?= e($t['wallet_name']) ?></td>
                            <td><?= date('d/m/Y', strtotime($t['transaction_date'])) ?></td>
                            <td class="align-right <?= $t['type'] === 'income' ? 'positive' : 'negative' ?>">
                                <?= $t['type'] === 'income' ? '+' : '−' ?><?= money($t['amount']) ?>
                            </td>
                            <td>
                                <div class="tx-actions">
                                    <a class="tx-icon-btn" href="index.php?page=transactions&edit=<?= $t['id'] ?>" title="Sửa">✎</a>
                                    <form method="post" onsubmit="return confirm('Bạn chắc chắn muốn xóa giao dịch này?')">
                                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                        <button class="tx-icon-btn del" name="delete_transaction" value="1" title="Xóa">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$transactions): ?>
                        <tr>
                            <td colspan="8" class="empty">Không tìm thấy giao dịch phù hợp.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tx-panel">
        <div class="tx-panel-head">
            <div>
                <h3>Top chi tiêu</h3>
                <p>Theo bộ lọc ngày</p>
            </div>
        </div>

        <?php if ($chartLabels): ?>
            <div class="tx-chart-wrap">
                <canvas id="topExpenseOnlyChart"></canvas>
            </div>
        <?php else: ?>
            <div class="empty">Chưa có dữ liệu chi tiêu để hiển thị biểu đồ.</div>
        <?php endif; ?>
    </div>
</div>

<div class="tx-modal-backdrop <?= $edit ? 'open' : '' ?>" id="txModal" onclick="if(event.target===this) closeTxModal()">
    <div class="tx-modal-box">
        <div class="tx-modal-head">
            <h3><?= $edit ? 'Chỉnh sửa giao dịch' : 'Thêm giao dịch mới' ?></h3>
            <?php if ($edit): ?>
                <a href="index.php?page=transactions" class="tx-modal-close">✕</a>
            <?php else: ?>
                <button type="button" class="tx-modal-close" onclick="closeTxModal()">✕</button>
            <?php endif; ?>
        </div>

        <form method="post" class="tx-modal-grid">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
            <input type="hidden" name="type" id="transactionType" value="<?= ($edit['type'] ?? 'expense') === 'income' ? 'income' : 'expense' ?>">

            <div class="span-2">
                <label>Loại giao dịch</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    <button type="button" id="btnTypeExpense" onclick="setTxType('expense')"
                        style="height:42px; border-radius:11px; font-weight:700; font-size:13px; cursor:pointer; border:2px solid #c96f70; background:#fff0ef; color:#c96f70;">
                        − Chi tiêu
                    </button>
                    <button type="button" id="btnTypeIncome" onclick="setTxType('income')"
                        style="height:42px; border-radius:11px; font-weight:700; font-size:13px; cursor:pointer; border:1px solid #dfe6e1; background:#f8faf9; color:#59665f;">
                        + Thu nhập
                    </button>
                </div>
            </div>

            <div>
                <label>Ví tiền</label>
                <select name="wallet_id" required>
                    <?php foreach ($wallets as $w): ?>
                        <option value="<?= $w['id'] ?>" <?= ($edit['wallet_id'] ?? '') == $w['id'] ? 'selected' : '' ?>><?= e($w['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Danh mục</label>
                <select name="category_id" id="txCategorySelect" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" data-type="<?= $c['type'] ?>" <?= ($edit['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= e($c['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Số tiền (VNĐ)</label>
                <input type="number" name="amount" min="1" step="1" required value="<?= e($edit['amount'] ?? '') ?>" placeholder="Ví dụ: 50000">
            </div>

            <div>
                <label>Ngày giao dịch</label>
                <input type="date" name="transaction_date" required value="<?= e($edit['transaction_date'] ?? date('Y-m-d')) ?>">
            </div>

            <div class="span-2">
                <label>Nội dung</label>
                <input name="description" value="<?= e($edit['description'] ?? '') ?>" placeholder="Ví dụ: Tiền lương, Ăn trưa, Đổ xăng...">
            </div>

            <div class="span-2">
                <label>Ghi chú</label>
                <textarea name="note" rows="2" placeholder="Thông tin bổ sung (không bắt buộc)"><?= e($edit['note'] ?? '') ?></textarea>
            </div>

            <div class="span-2" style="margin-top: 6px; display:flex; gap:10px; justify-content:flex-end;">
                <?php if ($edit): ?>
                    <a href="index.php?page=transactions" class="btn btn-light">Hủy</a>
                <?php else: ?>
                    <button type="button" class="btn btn-light" onclick="closeTxModal()">Hủy</button>
                <?php endif; ?>
                <button class="btn btn-primary" name="save_transaction" value="1">✓ Lưu giao dịch</button>
            </div>
        </form>
    </div>
</div>

<script>
function openNativeDate(el) {
    const icon = el.nextElementSibling;
    if (icon) icon.style.display = 'none';
    if (el.value && el.value.includes('/')) {
        const parts = el.value.split('/');
        if (parts.length === 3) el.value = `${parts[2]}-${parts[1]}-${parts[0]}`;
    }
    el.type = 'date';
}

function closeNativeDate(el) {
    const icon = el.nextElementSibling;
    if (!el.value) {
        el.type = 'text';
        if (icon) icon.style.display = 'inline';
    } else if (el.type === 'date' && el.value.includes('-')) {
        const parts = el.value.split('-');
        el.type = 'text';
        el.value = `${parts[2]}/${parts[1]}/${parts[0]}`;
        if (icon) icon.style.display = 'inline';
    }
}

['fromDateInput', 'toDateInput'].forEach(id => {
    const el = document.getElementById(id);
    if (el && el.value && el.value.includes('-')) {
        const parts = el.value.split('-');
        el.value = `${parts[2]}/${parts[1]}/${parts[0]}`;
    }
});

document.querySelector('.tx-filter-grid')?.addEventListener('submit', () => {
    ['fromDateInput', 'toDateInput'].forEach(id => {
        const el = document.getElementById(id);
        if (el && el.value && el.value.includes('/')) {
            const parts = el.value.split('/');
            if (parts.length === 3) el.value = `${parts[2]}-${parts[1]}-${parts[0]}`;
        }
    });
});

const txTypeInput = document.getElementById('transactionType');
const txCatSelect = document.getElementById('txCategorySelect');
const btnExp = document.getElementById('btnTypeExpense');
const btnInc = document.getElementById('btnTypeIncome');

const allCategories = [
    <?php foreach ($categories as $c): ?>
    { id: "<?= $c['id'] ?>", name: <?= json_encode($c['name'], JSON_UNESCAPED_UNICODE) ?>, type: "<?= $c['type'] ?>" },
    <?php endforeach; ?>
];
const initialCatId = "<?= $edit['category_id'] ?? '' ?>";

function setTxType(type) {
    txTypeInput.value = type;
    if (type === 'income') {
        btnInc.style.border = '2px solid #28a86d';
        btnInc.style.background = '#e8f5ed';
        btnInc.style.color = '#1e7e50';
        btnExp.style.border = '1px solid #dfe6e1';
        btnExp.style.background = '#f8faf9';
        btnExp.style.color = '#59665f';
    } else {
        btnExp.style.border = '2px solid #c96f70';
        btnExp.style.background = '#fff0ef';
        btnExp.style.color = '#c96f70';
        btnInc.style.border = '1px solid #dfe6e1';
        btnInc.style.background = '#f8faf9';
        btnInc.style.color = '#59665f';
    }
    const filtered = allCategories.filter(c => c.type === type);
    txCatSelect.innerHTML = '';
    filtered.forEach(c => {
        const opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name;
        if (c.id === initialCatId) opt.selected = true;
        txCatSelect.appendChild(opt);
    });
}
setTxType(txTypeInput.value);

function openTxModal() {
    document.getElementById('txModal').classList.add('open');
    setTxType(txTypeInput.value);
}
function closeTxModal() {
    <?php if ($edit): ?>
        window.location.href = 'index.php?page=transactions';
    <?php else: ?>
        document.getElementById('txModal').classList.remove('open');
    <?php endif; ?>
}

document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('topExpenseOnlyChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Chi tiêu (VNĐ)',
                    data: <?= json_encode($chartValues) ?>,
                    backgroundColor: <?= json_encode($chartColors) ?>,
                    borderRadius: 6,
                    barPercentage: 0.72
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { font: { size: 10 } } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 }, maxRotation: 40, minRotation: 30 } }
                }
            }
        });
    }
});
</script>