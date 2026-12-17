<?php
$typeLabels = [
    'cash'    => ['label' => 'Tiền mặt', 'code' => 'CASH', 'icon' => '💵'],
    'bank'    => ['label' => 'Ngân hàng', 'code' => 'BANK', 'icon' => '🏦'],
    'ewallet' => ['label' => 'Ví điện tử', 'code' => 'E-WALLET', 'icon' => '📱'],
    'saving'  => ['label' => 'Tiết kiệm', 'code' => 'SAVING', 'icon' => '💎'],
];

$presetColors = ['#0a503b', '#1b4965', '#5e4b8b', '#b5651d', '#2b6cb0', '#9b2c2c', '#2f855a'];
?>

<style>
/* ===== Compact & Balanced Fintech Wallets Design ===== */
.wallet-hero-grid {
    display: grid;
    grid-template-columns: 1.45fr 1fr;
    gap: 18px;
    margin-bottom: 20px;
    align-items: stretch;
}
.wallet-hero-grid > .panel {
    margin-bottom: 0;
}

/* Compact Form Panel */
.wallet-form-panel {
    border-radius: 18px !important;
    padding: 18px 20px !important;
    border: 1px solid #e6ece7 !important;
}
.wallet-form-panel .panel-head {
    margin-bottom: 12px;
}
.wallet-form-panel .panel-head h3 {
    font-size: 16px;
}
.wallet-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.wallet-form-grid .span-2 {
    grid-column: span 2;
}
.wallet-form-grid label {
    margin-bottom: 5px;
    font-size: 11px;
}
.wallet-form-grid input,
.wallet-form-grid select {
    height: 38px;
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 12.5px;
    background: #fafcfb;
}
.wallet-form-grid input:focus,
.wallet-form-grid select:focus {
    background: #fff;
}

/* Compact Color Swatches */
.color-selector-box {
    display: flex;
    align-items: center;
    gap: 6px;
    background: #fafcfb;
    border: 1px solid #dfe6e1;
    border-radius: 10px;
    padding: 4px 10px;
    height: 38px;
}
.swatch-btn {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 1px rgba(0,0,0,0.15);
    cursor: pointer;
    padding: 0;
    flex: none;
    transition: transform 0.15s ease;
}
.swatch-btn:hover {
    transform: scale(1.18);
}
.color-custom-input {
    width: 22px !important;
    height: 22px !important;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 50% !important;
    overflow: hidden;
    cursor: pointer;
    margin-left: auto;
    background: transparent !important;
}

/* Compact Total Wealth Card */
.wealth-summary-card {
    background: radial-gradient(circle at 100% 0%, #147a5b 0%, #073f31 60%, #042b21 100%) !important;
    color: #fff;
    border: none !important;
    border-radius: 18px !important;
    padding: 18px 20px !important;
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 28px rgba(7, 63, 49, 0.18) !important;
}
.wealth-summary-card::before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    top: -60px;
    right: -50px;
    pointer-events: none;
}
.ws-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.ws-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.12);
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: 0.8px;
    color: #c8f3de;
}
.ws-pill::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #4ade80;
    box-shadow: 0 0 6px #4ade80;
}
.ws-count {
    font-size: 11px;
    color: #a9d1bf;
    font-weight: 600;
}
.ws-balance {
    font-size: 27px;
    font-weight: 800;
    margin: 12px 0 3px;
    letter-spacing: -0.7px;
    line-height: 1.1;
}
.ws-subtitle {
    font-size: 11px;
    color: #a9d1bf;
    margin: 0 0 12px;
}

/* Allocation Multi-color Bar */
.ws-alloc-bar {
    height: 6px;
    border-radius: 999px;
    background: rgba(255,255,255,0.12);
    overflow: hidden;
    display: flex;
    gap: 2px;
    margin-bottom: 12px;
}
.ws-alloc-seg {
    height: 100%;
    transition: width 0.4s ease;
}

.ws-wallet-list {
    margin-top: auto;
    background: rgba(0, 0, 0, 0.22);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 12px;
    padding: 9px 12px;
    display: grid;
    gap: 7px;
    max-height: 120px;
    overflow-y: auto;
}
.ws-wallet-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
}
.ws-wallet-name {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #eaf7f0;
}
.ws-wallet-pct {
    font-size: 10px;
    color: #9ec5b4;
}

/* Section Title */
.wallets-section-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 4px 0 12px;
}
.wallets-section-head h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: #102a23;
}
.wallets-section-head p {
    margin: 2px 0 0;
    font-size: 11px;
    color: #78867f;
}

/* ===== Compact Virtual Bank Card Grid ===== */
.bank-cards-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
}
.virtual-card-wrap {
    background: #fff;
    border-radius: 18px;
    padding: 10px;
    border: 1px solid #e7ede8;
    box-shadow: 0 8px 22px rgba(18, 46, 36, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.virtual-card-wrap:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 28px rgba(18, 46, 36, 0.10);
}

/* Colored Card Face */
.v-card-face {
    background: linear-gradient(135deg, var(--c-base, #0a503b) 0%, color-mix(in srgb, var(--c-base, #0a503b) 72%, #000) 100%);
    border-radius: 13px;
    padding: 14px 16px;
    color: #fff;
    position: relative;
    overflow: hidden;
    min-height: 128px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.v-card-face::before {
    content: "";
    position: absolute;
    right: -25px;
    bottom: -35px;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: rgba(255,255,255,0.10);
    pointer-events: none;
}
.v-card-face::after {
    content: "";
    position: absolute;
    right: 28px;
    bottom: -50px;
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    pointer-events: none;
}

.v-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
    z-index: 1;
}
.v-card-title {
    display: flex;
    align-items: center;
    gap: 8px;
}
.v-card-emoji {
    width: 30px;
    height: 30px;
    border-radius: 9px;
    background: rgba(255,255,255,0.18);
    display: grid;
    place-items: center;
    font-size: 15px;
}
.v-card-title h4 {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
}
.v-card-title span {
    display: block;
    font-size: 9px;
    letter-spacing: 0.7px;
    opacity: 0.8;
    font-weight: 600;
}

/* Gold EMV Card Chip */
.v-card-chip {
    width: 28px;
    height: 20px;
    border-radius: 5px;
    background: linear-gradient(135deg, #f6e299 0%, #d4af37 55%, #b8860b 100%);
    position: relative;
    opacity: 0.92;
}
.v-card-chip::after {
    content: "";
    position: absolute;
    inset: 4px 6px;
    border: 1px solid rgba(90, 65, 10, 0.45);
    border-radius: 2px;
}

.v-card-bottom {
    position: relative;
    z-index: 1;
    margin-top: 14px;
}
.v-card-bal small {
    display: block;
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    opacity: 0.8;
    margin-bottom: 2px;
}
.v-card-bal strong {
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -0.4px;
}

/* Card Footer Stats & Actions */
.v-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 4px 2px;
    gap: 6px;
}
.v-mini-flows {
    display: flex;
    gap: 12px;
}
.v-flow-item {
    display: flex;
    flex-direction: column;
}
.v-flow-item span {
    font-size: 9.5px;
    color: #84918a;
    font-weight: 600;
}
.v-flow-item b {
    font-size: 11.5px;
}
.v-card-btns {
    display: flex;
    gap: 5px;
}
.v-card-btns form {
    margin: 0;
}
.v-action-btn {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    border: 1px solid #e5ebe6;
    background: #f8faf9;
    color: #36594a;
    display: grid;
    place-items: center;
    text-decoration: none;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.15s ease;
}
.v-action-btn:hover {
    background: #0a503b;
    color: #fff;
    border-color: #0a503b;
}
.v-action-btn.del:hover {
    background: #d9534f;
    border-color: #d9534f;
    color: #fff;
}

@media (max-width: 1150px) {
    .wallet-hero-grid { grid-template-columns: 1fr; }
    .bank-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 680px) {
    .bank-cards-grid { grid-template-columns: 1fr; }
    .wallet-form-grid { grid-template-columns: 1fr; }
    .wallet-form-grid .span-2 { grid-column: auto; }
}
</style>

<div class="wallet-hero-grid">
    <!-- Biểu mẫu tạo/chỉnh sửa ví tiền (gọn nhẹ) -->
    <div class="panel wallet-form-panel">
        <div class="panel-head">
            <div>
                <h3><?= $edit ? 'Chỉnh sửa ví tiền' : 'Tạo ví tiền mới' ?></h3>
                <p>Phân chia nguồn tiền rõ ràng để kiểm soát thu chi</p>
            </div>
            <?php if ($edit): ?>
                <a href="index.php?page=wallets" class="view-all" style="padding: 6px 10px; font-size: 11px;">✕ Hủy</a>
            <?php endif; ?>
        </div>

        <form method="post" class="wallet-form-grid">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

            <div class="span-2">
                <label>Tên ví / Tài khoản</label>
                <input name="name" required placeholder="Ví dụ: Tiền mặt, Vietcombank, Ví MoMo..." value="<?= e($edit['name'] ?? '') ?>">
            </div>

            <div>
                <label>Loại nguồn tiền</label>
                <select name="type">
                    <?php foreach ($typeLabels as $k => $info): ?>
                        <option value="<?= $k ?>" <?= ($edit['type'] ?? 'cash') === $k ? 'selected' : '' ?>>
                            <?= $info['icon'] ?> <?= $info['label'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label>Số dư ban đầu (VNĐ)</label>
                <input type="number" name="opening_balance" min="0" value="<?= $edit ? (float)$edit['balance'] : 0 ?>" <?= $edit ? 'disabled title="Số dư được cập nhật tự động theo giao dịch"' : '' ?>>
            </div>

            <div>
                <label>Màu sắc thẻ</label>
                <div class="color-selector-box">
                    <?php foreach ($presetColors as $hex): ?>
                        <button type="button" class="swatch-btn" style="background: <?= $hex ?>" onclick="document.getElementById('walletColorInput').value='<?= $hex ?>'" title="Chọn màu"></button>
                    <?php endforeach; ?>
                    <input id="walletColorInput" class="color-custom-input" type="color" name="color" value="<?= e($edit['color'] ?? '#0a503b') ?>" title="Tùy chỉnh màu">
                </div>
            </div>

            <div class="align-end">
                <button class="btn btn-primary" style="width: 100%; height: 38px; font-size: 13px; padding: 0 14px;" name="save_wallet" value="1">
                    <?= $edit ? '✓ Lưu thay đổi' : '＋ Tạo ví tiền' ?>
                </button>
            </div>
        </form>
    </div>

    <!-- Thẻ tổng hợp số dư -->
    <div class="panel wealth-summary-card">
        <div class="ws-top">
            <span class="ws-pill">TỔNG SỐ DƯ KHẢ DỤNG</span>
            <span class="ws-count"><?= count($wallets) ?> ví</span>
        </div>

        <div class="ws-balance"><?= money($total) ?></div>
        <p class="ws-subtitle">Tổng tài sản đang quản lý trên tất cả các ví.</p>

        <?php if ($total > 0 && $wallets): ?>
            <div class="ws-alloc-bar">
                <?php foreach ($wallets as $w): 
                    $wPct = max(0, ($w['balance'] / $total) * 100);
                    if ($wPct > 0):
                ?>
                    <div class="ws-alloc-seg" style="width: <?= $wPct ?>%; background: <?= e($w['color'] ?: '#4ade80') ?>;" title="<?= e($w['name']) ?>: <?= round($wPct) ?>%"></div>
                <?php endif; endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="ws-wallet-list">
            <?php foreach ($wallets as $w): 
                $pct = ($total > 0 && $w['balance'] > 0) ? round(($w['balance'] / $total) * 100) : 0;
            ?>
                <div class="ws-wallet-row">
                    <div class="ws-wallet-name">
                        <span class="dot" style="background: <?= e($w['color']) ?>"></span>
                        <span><?= e($w['name']) ?></span>
                        <?php if ($total > 0): ?>
                            <span class="ws-wallet-pct">(<?= $pct ?>%)</span>
                        <?php endif; ?>
                    </div>
                    <b><?= money($w['balance']) ?></b>
                </div>
            <?php endforeach; ?>
            <?php if (!$wallets): ?>
                <div style="text-align:center; font-size:11px; color:#a9d1bf;">Chưa có dữ liệu ví tiền.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tiêu đề danh sách thẻ ví -->
<div class="wallets-section-head">
    <div>
        <h3>Thẻ ví của bạn</h3>
        <p>Quản lý chi tiết số dư và dòng tiền từng ví</p>
    </div>
</div>

<!-- Danh sách thẻ ví ảo -->
<div class="bank-cards-grid">
    <?php foreach ($wallets as $w): 
        $info = $typeLabels[$w['type']] ?? ['label' => 'Ví khác', 'code' => 'WALLET', 'icon' => '💳'];
        $baseColor = e($w['color'] ?: '#0a503b');
    ?>
        <div class="virtual-card-wrap">
            <div class="v-card-face" style="--c-base: <?= $baseColor ?>">
                <div class="v-card-top">
                    <div class="v-card-title">
                        <div class="v-card-emoji"><?= $info['icon'] ?></div>
                        <div>
                            <h4><?= e($w['name']) ?></h4>
                            <span><?= $info['code'] ?></span>
                        </div>
                    </div>
                    <div class="v-card-chip"></div>
                </div>

                <div class="v-card-bottom">
                    <div class="v-card-bal">
                        <small>Số dư hiện tại</small>
                        <strong><?= money($w['balance']) ?></strong>
                    </div>
                </div>
            </div>

            <div class="v-card-footer">
                <div class="v-mini-flows">
                    <div class="v-flow-item">
                        <span>Tổng thu</span>
                        <b class="positive">+<?= money($w['inc'] ?? 0) ?></b>
                    </div>
                    <div class="v-flow-item">
                        <span>Tổng chi</span>
                        <b class="negative">−<?= money($w['exp'] ?? 0) ?></b>
                    </div>
                </div>

                <div class="v-card-btns">
                    <a class="v-action-btn" href="index.php?page=wallets&edit=<?= $w['id'] ?>" title="Sửa ví">✎</a>
                    <form method="post" onsubmit="return confirm('Xóa ví này?')">
                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= $w['id'] ?>">
                        <button class="v-action-btn del" name="delete_wallet" value="1" title="Xóa ví">⌫</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (!$wallets): ?>
        <div class="panel wide empty">Bạn chưa có ví nào. Hãy tạo ví đầu tiên ở khung bên trên!</div>
    <?php endif; ?>
</div>