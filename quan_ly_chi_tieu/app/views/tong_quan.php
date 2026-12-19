<div class="dashboard-toolbar">
    <form class="month-filter" method="get">
        <input type="hidden" name="page" value="dashboard">
        <label class="sr-only" for="dashboardMonth">Chọn tháng</label>
        <input id="dashboardMonth" type="month" name="month" value="<?= e($month) ?>">
        <button class="btn btn-primary" type="submit">⌕　Xem dữ liệu</button>
    </form>
    <button class="btn btn-outline" type="button" onclick="window.print()">▤　Xuất báo cáo PDF</button>
</div>

<div class="stats-grid">
    <article class="stat-card stat-income">
        <span class="stat-icon">↓</span>
        <small>Thu nhập</small>
        <strong><?= money($tot['income']) ?></strong>
    </article>
    <article class="stat-card stat-expense">
        <span class="stat-icon">↑</span>
        <small>Chi tiêu</small>
        <strong><?= money($tot['expense']) ?></strong>
    </article>
    <article class="stat-card stat-balance">
        <span class="stat-icon">⚖</span>
        <small>Cân đối</small>
        <strong><?= money($tot['income'] - $tot['expense']) ?></strong>
    </article>
    <article class="stat-card stat-wallet">
        <span class="stat-icon">▣</span>
        <small>Tổng số dư ví</small>
        <strong><?= money($balance) ?></strong>
    </article>
</div>

<div class="dashboard-grid">
    <section class="panel flow-panel">
        <div class="panel-head">
            <div><h3>Thu nhập và chi tiêu theo ngày</h3><p>Biến động thu chi từng ngày trong tháng <?= date('m/Y', strtotime($month . '-01')) ?></p></div>
            <span class="panel-period">Theo từng ngày</span>
        </div>
        <div class="chart-area"><canvas id="flowChart"></canvas></div>
    </section>
    <section class="panel category-panel">
        <div class="panel-head"><div><h3>Cơ cấu chi tiêu</h3><p>Theo danh mục trong tháng</p></div></div>
        <?php if ($byCategory): ?>
            <div class="category-chart-wrap"><div class="donut-wrap"><canvas id="categoryChart"></canvas><div class="donut-center"><b><?= money($tot['expense']) ?></b><span>Tổng chi</span></div></div>
                <div class="category-legend">
                    <?php foreach (array_slice($byCategory, 0, 7) as $category): $percent = $tot['expense'] > 0 ? round($category['total'] / $tot['expense'] * 100) : 0; ?>
                        <div><i style="background:<?= e($category['color'] ?: '#4c9b7a') ?>"></i><span><?= e($category['name']) ?></span><b><?= $percent ?>%</b></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?><div class="empty">Chưa có dữ liệu chi tiêu trong tháng này.</div><?php endif; ?>
    </section>
    <section class="panel recent-panel">
        <div class="panel-head"><div><h3>Giao dịch gần đây</h3><p>Các khoản thu chi mới nhất của bạn</p></div><a href="index.php?page=transactions" class="view-all">Xem tất cả →</a></div>
        <?php if (!$recent): ?>
            <div class="empty">Chưa có giao dịch. Hãy thêm giao dịch đầu tiên của bạn.</div>
        <?php else: ?>
            <div class="table-wrap"><table><thead><tr><th>Ngày</th><th>Nội dung</th><th>Loại</th><th class="align-right">Số tiền</th></tr></thead><tbody>
            <?php foreach ($recent as $transaction): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($transaction['transaction_date'])) ?></td>
                    <td><b><?= e($transaction['description'] ?: 'Giao dịch') ?></b><small class="table-subline"><?= e($transaction['category_name'] ?? '') ?> · <?= e($transaction['wallet_name'] ?? '') ?></small></td>
                    <td><span class="transaction-badge <?= $transaction['type'] === 'income' ? 'income' : 'expense' ?>"><?= $transaction['type'] === 'income' ? 'Thu nhập' : 'Chi tiêu' ?></span></td>
                    <td class="align-right <?= $transaction['type'] === 'income' ? 'positive' : 'negative' ?>"><?= $transaction['type'] === 'income' ? '+' : '−' ?><?= money($transaction['amount']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
    <section class="panel budgets-panel">
        <div class="panel-head"><div><h3>Ngân sách tháng</h3><p>Theo dõi mức chi tiêu theo hạn mức</p></div><a href="index.php?page=budgets" class="view-all">⚙ Quản lý</a></div>
        <?php if (!empty($dashboardBudgets)): foreach ($dashboardBudgets as $budget): $percent = $budget['limit_amount'] > 0 ? min(100, round($budget['spent'] / $budget['limit_amount'] * 100)) : 0; ?>
            <div class="budget-progress-item">
                <span class="budget-category-icon" style="background:<?= e($budget['color'] ?: '#4c9b7a') ?>22;color:<?= e($budget['color'] ?: '#4c9b7a') ?>">◈</span>
                <div class="budget-progress-content"><div class="budget-progress-top"><b><?= e($budget['category_name']) ?></b><span><?= money($budget['spent']) ?> / <?= money($budget['limit_amount']) ?></span></div><div class="progress"><span style="width:<?= $percent ?>%;background:<?= e($budget['color'] ?: '#4c9b7a') ?>"></span></div><small><?= $percent ?>% đã sử dụng</small></div>
            </div>
        <?php endforeach; else: ?><div class="empty">Bạn chưa thiết lập ngân sách tháng này. <a href="index.php?page=budgets">Tạo ngân sách</a></div><?php endif; ?>
    </section>
</div>
<script>window.financeData = {flow: <?= json_encode($chart, JSON_UNESCAPED_UNICODE) ?>, categories: <?= json_encode($byCategory, JSON_UNESCAPED_UNICODE) ?>};</script>
