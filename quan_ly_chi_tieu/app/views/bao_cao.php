<?php
$uid = $_SESSION['user_id'] ?? 0;
$reportBudgets = [];
$totalBudgetMonth = 0;

if (isset($pdo) && $uid) {
    $stBg = $pdo->prepare("
        SELECT b.id, b.limit_amount, c.id AS category_id, c.name AS category_name, c.color,
               COALESCE((
                   SELECT SUM(t.amount)
                   FROM transactions t
                   WHERE t.user_id = b.user_id
                     AND t.category_id = b.category_id
                     AND t.type = 'expense'
                     AND DATE_FORMAT(t.transaction_date, '%Y-%m') = b.month
               ), 0) AS spent
        FROM budgets b
        JOIN categories c ON c.id = b.category_id
        WHERE b.user_id = ? AND b.month = ?
        ORDER BY c.name
    ");
    $stBg->execute([$uid, $month]);
    $reportBudgets = $stBg->fetchAll();
    foreach ($reportBudgets as $rb) {
        $totalBudgetMonth += (float)$rb['limit_amount'];
    }
}

$diffAmount = (float)($tot['income'] ?? 0) - (float)($tot['expense'] ?? 0);

function formatReportVnMonth($ym) {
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
$currentMonthLabel = formatReportVnMonth($month ?? date('Y-m'));
$monthSlash = date('m/Y', strtotime(($month ?? date('Y-m')) . '-01'));

$donutLabels = [];
$donutValues = [];
$donutColors = [];
$defaultPalette = ['#e0a96d', '#9b83b5', '#d77b78', '#d47a84', '#6e9fb5', '#c2a76e', '#82a99a'];

foreach ($categories as $idx => $cat) {
    $donutLabels[] = $cat['name'];
    $donutValues[] = (float)$cat['total'];
    $donutColors[] = !empty($cat['color']) ? $cat['color'] : $defaultPalette[$idx % count($defaultPalette)];
}
?>

<style>
.rp-filter-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 18px 22px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}
.rp-filter-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr 1fr 1fr;
    gap: 14px;
    align-items: end;
}
.rp-filter-card label {
    font-size: 11.5px;
    font-weight: 700;
    color: #59665f;
    margin-bottom: 6px;
    display: block;
}
.rp-month-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.rp-month-wrap input {
    width: 100%;
    height: 42px;
    border-radius: 11px;
    font-size: 13px;
    padding: 8px 36px 8px 14px;
}
.rp-month-icon {
    position: absolute;
    right: 12px;
    font-size: 14px;
    color: #59665f;
    pointer-events: none;
}
.rp-btn-dark {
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
    text-decoration: none;
    transition: background 0.15s ease;
}
.rp-btn-dark:hover { background: #29483c; }
.rp-btn-light {
    width: 100%;
    height: 42px;
    border-radius: 11px;
    background: #f4f7f5;
    color: #1c3d32;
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
.rp-btn-light:hover { background: #e8f0ec; }

.rp-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}
.rp-kpi-card {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 18px 20px;
    box-shadow: var(--shadow);
}
.rp-kpi-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: grid;
    place-items: center;
    font-size: 16px;
    color: #fff;
    margin-bottom: 12px;
}
.rp-kpi-label {
    font-size: 11.5px;
    font-weight: 600;
    color: #7b8881;
    margin: 0 0 4px;
}
.rp-kpi-value {
    font-size: 19px;
    font-weight: 800;
    color: #142b25;
    margin: 0;
    letter-spacing: -0.3px;
}

.rp-mid-grid {
    display: grid;
    grid-template-columns: 1fr 1.15fr;
    gap: 18px;
    margin-bottom: 20px;
    align-items: stretch;
}
.rp-panel {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 18px;
    padding: 20px 22px;
    box-shadow: var(--shadow);
}
.rp-panel h3 {
    margin: 0 0 16px;
    font-size: 16.5px;
    font-weight: 800;
    color: #142b25;
}
.rp-donut-wrap {
    height: 250px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rp-bg-table {
    width: 100%;
    border-collapse: collapse;
}
.rp-bg-table th {
    font-size: 11px;
    font-weight: 700;
    color: #7b8881;
    padding: 8px 6px 10px;
    border-bottom: 1px solid #eef2ef;
    text-align: left;
}
.rp-bg-table th.num,
.rp-bg-table td.num {
    text-align: right;
}
.rp-bg-table td {
    padding: 12px 6px;
    font-size: 12.5px;
    border-bottom: 1px solid #f4f7f5;
    vertical-align: middle;
}
.rp-bg-table tr:last-child td {
    border-bottom: 0;
}
.rp-cat-cell {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    color: #2b3a34;
}
.rp-cat-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex: none;
}
.rp-mini-track {
    width: 110px;
    height: 7px;
    border-radius: 999px;
    background: #eef2ef;
    overflow: hidden;
    display: inline-block;
    vertical-align: middle;
}
.rp-mini-fill {
    height: 100%;
    border-radius: 999px;
}

.rp-tx-table th {
    background: #f8faf8;
    font-size: 11px;
    color: #7b8881;
    padding: 11px 12px;
}
.rp-tx-table td {
    padding: 12px;
    font-size: 12.5px;
}

/* CSV Modal */
.rp-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 35, 28, 0.45);
    backdrop-filter: blur(3px);
    display: none;
    place-items: center;
    z-index: 999;
    padding: 16px;
}
.rp-modal-backdrop.open { display: grid; }
.rp-modal-box {
    background: #fff;
    width: min(100%, 520px);
    border-radius: 22px;
    padding: 24px 26px;
    box-shadow: 0 24px 60px rgba(10, 35, 25, 0.25);
}
.rp-modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.rp-modal-head h3 { margin: 0; font-size: 18px; font-weight: 800; }
.rp-modal-close {
    width: 32px; height: 32px; border-radius: 50%;
    border: 1px solid #e5ebe6; background: #f8faf9;
    cursor: pointer; font-size: 14px; display: grid; place-items: center;
}
.csv-guide-box {
    background: #f7faf8;
    border: 1px dashed #c6d6cd;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 12px;
    color: #3c4f47;
    line-height: 1.6;
}

@media (max-width: 1100px) {
    .rp-filter-grid { grid-template-columns: repeat(2, 1fr); }
    .rp-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .rp-mid-grid { grid-template-columns: 1fr; }
}
@media (max-width: 680px) {
    .rp-filter-grid { grid-template-columns: 1fr; }
    .rp-kpi-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Thanh chọn tháng báo cáo + nút Xem báo cáo + Nhập CSV + Xuất CSV -->
<div class="rp-filter-card">
    <form method="get" class="rp-filter-grid" id="reportFilterForm">
        <input type="hidden" name="page" value="reports">

        <div>
            <label>Tháng báo cáo</label>
            <div class="rp-month-wrap">
                <input type="text" name="month" id="reportMonthInput"
                       value="<?= e($currentMonthLabel) ?>"
                       data-ym="<?= e($month) ?>"
                       onfocus="openRpMonth(this)" onblur="closeRpMonth(this)">
                <span class="rp-month-icon">📅</span>
            </div>
        </div>

        <div>
            <button type="submit" class="rp-btn-dark">▼ Xem báo cáo</button>
        </div>

        <div>
            <button type="button" class="rp-btn-light" onclick="openRpCsvModal()">📥 Nhập CSV</button>
        </div>

        <div>
            <a href="index.php?page=reports&month=<?= urlencode($month) ?>&export_csv=1" class="rp-btn-dark">📤 Xuất CSV</a>
        </div>
    </form>
</div>

<!-- 4 thẻ tổng hợp số liệu -->
<div class="rp-kpi-grid">
    <div class="rp-kpi-card">
        <div class="rp-kpi-icon" style="background: #5ca684;">📈</div>
        <p class="rp-kpi-label">Tổng thu</p>
        <p class="rp-kpi-value"><?= money($tot['income'] ?? 0) ?></p>
    </div>

    <div class="rp-kpi-card">
        <div class="rp-kpi-icon" style="background: #d97a7a;">📉</div>
        <p class="rp-kpi-label">Tổng chi</p>
        <p class="rp-kpi-value"><?= money($tot['expense'] ?? 0) ?></p>
    </div>

    <div class="rp-kpi-card">
        <div class="rp-kpi-icon" style="background: #6e9fb5;">⚖️</div>
        <p class="rp-kpi-label">Chênh lệch</p>
        <p class="rp-kpi-value"><?= money($diffAmount) ?></p>
    </div>

    <div class="rp-kpi-card">
        <div class="rp-kpi-icon" style="background: #e0a96d;">🎯</div>
        <p class="rp-kpi-label">Ngân sách</p>
        <p class="rp-kpi-value"><?= money($totalBudgetMonth) ?></p>
    </div>
</div>

<!-- Phần giữa -->
<div class="rp-mid-grid">
    <div class="rp-panel">
        <h3>Chi tiêu theo danh mục</h3>
        <?php if ($donutLabels): ?>
            <div class="rp-donut-wrap">
                <canvas id="reportDonutChart"></canvas>
            </div>
        <?php else: ?>
            <div class="empty">Chưa có dữ liệu chi tiêu trong tháng này.</div>
        <?php endif; ?>
    </div>

    <div class="rp-panel">
        <h3>Ngân sách và thực chi</h3>
        <?php if ($reportBudgets): ?>
            <div class="table-wrap">
                <table class="rp-bg-table">
                    <thead>
                        <tr>
                            <th>Danh mục</th>
                            <th class="num">Ngân sách</th>
                            <th class="num">Đã chi</th>
                            <th style="padding-left:14px;">Tiến độ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reportBudgets as $rb):
                            $lim = (float)$rb['limit_amount'];
                            $sp  = (float)$rb['spent'];
                            $pct = $lim > 0 ? min(100, round(($sp / $lim) * 100)) : 0;
                            $cCol = e($rb['color'] ?: '#4c9b7a');
                            if ($sp > $lim) $cCol = '#d9534f';
                        ?>
                            <tr>
                                <td>
                                    <span class="rp-cat-cell">
                                        <span class="rp-cat-dot" style="background: <?= e($rb['color'] ?: '#4c9b7a') ?>"></span>
                                        <?= e($rb['category_name']) ?>
                                    </span>
                                </td>
                                <td class="num"><b><?= money($lim) ?></b></td>
                                <td class="num"><?= money($sp) ?></td>
                                <td style="padding-left:14px;">
                                    <div class="rp-mini-track">
                                        <div class="rp-mini-fill" style="width: <?= $pct ?>%; background: <?= $cCol ?>;"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty">Chưa thiết lập ngân sách cho tháng này.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Bảng chi tiết giao dịch bên dưới -->
<div class="rp-panel">
    <h3>Chi tiết giao dịch tháng <?= e($monthSlash) ?></h3>
    <div class="table-wrap">
        <table class="rp-tx-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Nội dung</th>
                    <th>Loại</th>
                    <th>Danh mục</th>
                    <th>Ví</th>
                    <th>Ngày</th>
                    <th class="align-right">Số tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><b>GD<?= str_pad($t['id'], 5, '0', STR_PAD_LEFT) ?></b></td>
                        <td><?= e($t['description'] ?: 'Giao dịch') ?></td>
                        <td>
                            <span class="tag <?= $t['type'] ?>">
                                <?= $t['type'] === 'income' ? 'Thu nhập' : 'Chi tiêu' ?>
                            </span>
                        </td>
                        <td><?= e($t['category_name']) ?></td>
                        <td><?= e($t['wallet_name']) ?></td>
                        <td><?= date('d/m/Y', strtotime($t['transaction_date'])) ?></td>
                        <td class="align-right <?= $t['type'] === 'income' ? 'positive' : 'negative' ?>">
                            <?= $t['type'] === 'income' ? '+' : '−' ?><?= money($t['amount']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$transactions): ?>
                    <tr>
                        <td colspan="7" class="empty">Không có giao dịch nào trong tháng <?= e($monthSlash) ?>.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Popup Nhập CSV UTF-8 -->
<div class="rp-modal-backdrop" id="rpCsvModal" onclick="if(event.target===this) closeRpCsvModal()">
    <div class="rp-modal-box">
        <div class="rp-modal-head">
            <h3>Nhập dữ liệu từ CSV (UTF-8)</h3>
            <button type="button" class="rp-modal-close" onclick="closeRpCsvModal()">✕</button>
        </div>

        <form method="post" action="index.php?page=reports&month=<?= urlencode($month) ?>" enctype="multipart/form-data" style="display:grid; gap:14px;">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

            <div class="csv-guide-box">
                <b>Hướng dẫn định dạng tệp CSV:</b><br>
- Các cột: <code>id, type, wallet_name, category_name, amount, transaction_date, description, note</code><br>
- Giá trị <b>type</b>: <code>expense</code> (Chi tiêu) hoặc <code>income</code> (Thu nhập).<br>
- Giữ nguyên <b>id</b> để cập nhật giao dịch cũ, hoặc để trống <b>id</b> để thêm giao dịch mới.
                <div style="margin-top:8px;">
                    <a href="index.php?page=reports&download_sample=1" class="btn btn-light" style="padding:7px 12px; font-size:12px;">
                        📄 Tải tệp CSV mẫu
                    </a>
                </div>
            </div>

            <div>
                <label>Chọn tệp .CSV (UTF-8)</label>
                <input type="file" name="csv_file" accept=".csv,text/csv" required style="padding:9px;">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:4px;">
                <button type="button" class="btn btn-light" onclick="closeRpCsvModal()">Đóng</button>
                <button type="submit" name="import_csv" value="1" class="btn btn-primary">📥 Tiến hành nhập</button>
            </div>
        </form>
    </div>
</div>

<script>
const rpVnMonths = {
    '01': 'Một', '02': 'Hai', '03': 'Ba', '04': 'Tư',
    '05': 'Năm', '06': 'Sáu', '07': 'Bảy', '08': 'Tám',
    '09': 'Chín', '10': 'Mười', '11': 'Mười Một', '12': 'Mười Hai'
};

function openRpMonth(el) {
    const icon = el.nextElementSibling;
    if (icon) icon.style.display = 'none';
    const ym = el.dataset.ym || '<?= e($month) ?>';
    el.type = 'month';
    el.value = ym;
}

function closeRpMonth(el) {
    const icon = el.nextElementSibling;
    if (el.type === 'month' && el.value) {
        el.dataset.ym = el.value;
        const parts = el.value.split('-');
        el.type = 'text';
        if (parts.length === 2 && rpVnMonths[parts[1]]) {
            el.value = `Tháng ${rpVnMonths[parts[1]]} ${parts[0]}`;
        }
        if (icon) icon.style.display = 'inline';
    }
}

document.getElementById('reportFilterForm')?.addEventListener('submit', () => {
    const el = document.getElementById('reportMonthInput');
    if (el && el.type === 'text') {
        el.value = el.dataset.ym || '<?= e($month) ?>';
    }
});

function openRpCsvModal() { document.getElementById('rpCsvModal').classList.add('open'); }
function closeRpCsvModal() { document.getElementById('rpCsvModal').classList.remove('open'); }

document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('reportDonutChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($donutLabels, JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    data: <?= json_encode($donutValues) ?>,
                    backgroundColor: <?= json_encode($donutColors) ?>,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 14, boxHeight: 8, padding: 12, font: { size: 11 } }
                    }
                }
            }
        });
    }
});
</script>