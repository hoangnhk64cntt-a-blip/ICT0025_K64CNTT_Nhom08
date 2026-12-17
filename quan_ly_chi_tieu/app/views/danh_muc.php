<?php
function getDefaultCatIconKey($cat) {
    if (!empty($cat['icon'])) return $cat['icon'];
    $name = mb_strtolower($cat['name'] ?? '', 'UTF-8');
    if (str_contains($name, 'du lịch') || str_contains($name, 'bay')) return 'plane';
    if (str_contains($name, 'ăn') || str_contains($name, 'uống')) return 'utensils';
    if (str_contains($name, 'đi lại') || str_contains($name, 'xe')) return 'car';
    if (str_contains($name, 'giải trí') || str_contains($name, 'phim')) return 'film';
    if (str_contains($name, 'học')) return 'book';
    if (str_contains($name, 'mua') || str_contains($name, 'sắm')) return 'bag';
    if (str_contains($name, 'nhà')) return 'home';
    if (str_contains($name, 'sức khỏe') || str_contains($name, 'y tế')) return 'heart';
    if (str_contains($name, 'lương')) return 'briefcase';
    if (str_contains($name, 'thưởng')) return 'gift';
    if (str_contains($name, 'đầu tư')) return 'chart';
    return ($cat['type'] ?? '') === 'income' ? 'wallet' : 'tag';
}

$iconOptions = [
    'utensils'  => ['emoji' => '🍴', 'label' => '🍴 Ăn uống'],
    'car'       => ['emoji' => '🛵', 'label' => '🛵 Di chuyển'],
    'plane'     => ['emoji' => '✈️', 'label' => '✈️ Du lịch'],
    'film'      => ['emoji' => '🎬', 'label' => '🎬 Giải trí'],
    'book'      => ['emoji' => '📘', 'label' => '📘 Học tập'],
    'bag'       => ['emoji' => '🛍️', 'label' => '🛍️ Mua sắm'],
    'home'      => ['emoji' => '🏠', 'label' => '🏠 Nhà ở'],
    'heart'     => ['emoji' => '❤️', 'label' => '❤️ Sức khỏe'],
    'briefcase' => ['emoji' => '💼', 'label' => '💼 Lương / Công việc'],
    'gift'      => ['emoji' => '🎁', 'label' => '🎁 Thưởng / Quà tặng'],
    'chart'     => ['emoji' => '📈', 'label' => '📈 Đầu tư'],
    'coffee'    => ['emoji' => '☕', 'label' => '☕ Cà phê'],
    'wallet'    => ['emoji' => '💰', 'label' => '💰 Tiền tệ'],
    'tag'       => ['emoji' => '🏷️', 'label' => '🏷️ Khác'],
];
?>

<style>
/* ===== Modern Category Management ===== */
.cat-main-container {
    background: #fff;
    border: 1px solid #e9eeea;
    border-radius: 20px;
    padding: 22px 24px;
    box-shadow: var(--shadow);
}
.cat-container-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
}
.cat-container-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #142b25;
}
.cat-btn-add {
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
.cat-btn-add:hover { background: #1d3f33; }

.cat-cards-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
}
.cat-item-card {
    background: #fcfdfc;
    border: 1px solid #e8ede9;
    border-radius: 16px;
    padding: 16px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
}
.cat-item-card:hover {
    background: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(20, 48, 38, 0.08);
}
.cat-item-left {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 8px;
}
.cat-icon-box {
    width: 38px;
    height: 38px;
    border-radius: 11px;
    display: grid;
    place-items: center;
    font-size: 18px;
    color: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
.cat-item-name {
    font-size: 14.5px;
    font-weight: 800;
    color: #162e27;
    margin: 0;
}
.cat-type-badge {
    font-size: 10.5px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
}
.cat-type-badge.expense {
    background: #fae6e6;
    color: #c55a5b;
}
.cat-type-badge.income {
    background: #e1f3e8;
    color: #268a59;
}

.cat-item-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    align-self: center;
}
.cat-item-actions form { margin: 0; }
.cat-action-btn {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    border: 1px solid #e6ece7;
    background: #f4f7f5;
    color: #4a6358;
    display: grid;
    place-items: center;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    transition: all 0.15s ease;
}
.cat-action-btn:hover {
    background: #2e5949;
    color: #fff;
    border-color: #2e5949;
}
.cat-action-btn.del:hover {
    background: #d9534f;
    color: #fff;
    border-color: #d9534f;
}

/* Modal Popup */
.cat-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 35, 28, 0.45);
    backdrop-filter: blur(3px);
    display: none;
    place-items: center;
    z-index: 999;
    padding: 16px;
}
.cat-modal-backdrop.open { display: grid; }
.cat-modal-box {
    background: #fff;
    width: min(100%, 490px);
    border-radius: 22px;
    padding: 24px 26px;
    box-shadow: 0 24px 60px rgba(10, 35, 25, 0.25);
    animation: catPop 0.18s ease-out;
}
@keyframes catPop {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.cat-modal-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}
.cat-modal-head h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #142b25;
}
.cat-modal-close {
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
.cat-modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
.cat-modal-grid .span-2 { grid-column: span 2; }
.cat-color-box {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    border: 1px solid #dfe6e1;
    border-radius: 12px;
    padding: 5px 10px;
    height: 42px;
    background: #fff;
}
.cat-color-box input[type="color"] {
    width: 34px;
    height: 28px;
    padding: 0;
    border: 0;
    border-radius: 7px;
    cursor: pointer;
    background: transparent;
}
.cat-modal-footer {
    grid-column: span 2;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 8px;
}

@media (max-width: 1180px) { .cat-cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 820px) { .cat-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 540px) {
    .cat-cards-grid { grid-template-columns: 1fr; }
    .cat-modal-grid { grid-template-columns: 1fr; }
    .cat-modal-grid .span-2, .cat-modal-footer { grid-column: auto; }
}
</style>

<div class="cat-main-container">
    <div class="cat-container-head">
        <h3>Danh mục cá nhân</h3>
        <button type="button" class="cat-btn-add" onclick="openCatModal()">＋ Thêm danh mục</button>
    </div>

    <div class="cat-cards-grid">
        <?php foreach ($categories as $c): 
            $bgColor = e($c['color'] ?: '#4c9b7a');
            $defKey = getDefaultCatIconKey($c);
            $defEmoji = $iconOptions[$defKey]['emoji'] ?? '🏷️';
        ?>
            <div class="cat-item-card">
                <div class="cat-item-left">
                    <div class="cat-icon-box" style="background: <?= $bgColor ?>" data-cat-id="<?= $c['id'] ?>" data-cat-name="<?= e($c['name']) ?>">
                        <?= $defEmoji ?>
                    </div>
                    <h4 class="cat-item-name"><?= e($c['name']) ?></h4>
                    <span class="cat-type-badge <?= $c['type'] ?>">
                        <?= $c['type'] === 'income' ? 'Thu nhập' : 'Chi tiêu' ?>
                    </span>
                </div>

                <div class="cat-item-actions">
                    <a class="cat-action-btn" href="index.php?page=categories&edit=<?= $c['id'] ?>" title="Sửa danh mục">✎</a>
                    <form method="post" onsubmit="return confirm('Xóa danh mục này?')">
                        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button class="cat-action-btn del" name="delete_category" value="1" title="Xóa danh mục">🗑</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (!$categories): ?>
            <div class="empty" style="grid-column: 1 / -1;">Chưa có danh mục nào. Hãy nhấn "+ Thêm danh mục" để tạo mới.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Popup -->
<div class="cat-modal-backdrop <?= $edit ? 'open' : '' ?>" id="catModal" onclick="if(event.target===this) closeCatModal()">
    <div class="cat-modal-box">
        <div class="cat-modal-head">
            <h3><?= $edit ? 'Sửa danh mục' : 'Thêm danh mục mới' ?></h3>
            <?php if ($edit): ?>
                <a href="index.php?page=categories" class="cat-modal-close">✕</a>
            <?php else: ?>
                <button type="button" class="cat-modal-close" onclick="closeCatModal()">✕</button>
            <?php endif; ?>
        </div>

        <form method="post" class="cat-modal-grid" id="catForm">
            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" id="catIdInput" value="<?= $edit['id'] ?? '' ?>">

            <div class="span-2">
                <label>Tên danh mục</label>
                <input name="name" id="catNameInput" required placeholder="Ví dụ: Ăn uống, Du lịch, Tiền lương..." value="<?= e($edit['name'] ?? '') ?>">
            </div>

            <div>
                <label>Loại</label>
                <select name="type">
                    <option value="expense" <?= ($edit['type'] ?? 'expense') === 'expense' ? 'selected' : '' ?>>Chi tiêu</option>
                    <option value="income" <?= ($edit['type'] ?? '') === 'income' ? 'selected' : '' ?>>Thu nhập</option>
                </select>
            </div>

            <div>
                <label>Biểu tượng (Icon)</label>
                <select name="icon" id="catIconSelect">
                    <?php 
                    $curIcon = $edit ? getDefaultCatIconKey($edit) : 'utensils';
                    foreach ($iconOptions as $val => $opt): ?>
                        <option value="<?= $val ?>" <?= $curIcon === $val ? 'selected' : '' ?>><?= $opt['label'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="span-2">
                <label>Màu</label>
                <div class="cat-color-box">
                    <input type="color" name="color" value="<?= e($edit['color'] ?? '#d77b78') ?>">
                    <span class="muted" style="font-size:12px;">Chọn màu hiển thị</span>
                </div>
            </div>

            <div class="cat-modal-footer">
                <?php if ($edit): ?>
                    <a href="index.php?page=categories" class="btn btn-light">Đóng</a>
                <?php else: ?>
                    <button type="button" class="btn btn-light" onclick="closeCatModal()">Đóng</button>
                <?php endif; ?>
                <button class="btn btn-primary" name="save_category" value="1">Lưu danh mục</button>
            </div>
        </form>
    </div>
</div>

<script>
const iconEmojiMap = {
    <?php foreach ($iconOptions as $val => $opt): ?>
    "<?= $val ?>": "<?= $opt['emoji'] ?>",
    <?php endforeach; ?>
};

function getSavedIcons() {
    try { return JSON.parse(localStorage.getItem('user_cat_icons') || '{}'); }
    catch (e) { return {}; }
}

// Lưu biểu tượng đã chọn khi nhấn Lưu danh mục
document.getElementById('catForm')?.addEventListener('submit', () => {
    const id = document.getElementById('catIdInput').value;
    const name = document.getElementById('catNameInput').value.trim().toLowerCase();
    const iconKey = document.getElementById('catIconSelect').value;
    const saved = getSavedIcons();

    if (id) saved['id_' + id] = iconKey;
    if (name) saved['name_' + name] = iconKey;
    localStorage.setItem('user_cat_icons', JSON.stringify(saved));
});

// Tải biểu tượng đã lưu để hiển thị trên thẻ và trong danh sách chọn khi chỉnh sửa
document.addEventListener('DOMContentLoaded', () => {
    const saved = getSavedIcons();

    document.querySelectorAll('.cat-icon-box').forEach(box => {
        const id = box.dataset.catId;
        const name = (box.dataset.catName || '').trim().toLowerCase();
        const key = saved['id_' + id] || saved['name_' + name];
        if (key && iconEmojiMap[key]) {
            box.textContent = iconEmojiMap[key];
        }
    });

    // Nếu đang mở giao diện chỉnh sửa, tự động chọn biểu tượng đã lưu trong thẻ Select
    const editId = document.getElementById('catIdInput')?.value;
    const editName = (document.getElementById('catNameInput')?.value || '').trim().toLowerCase();
    if (editId || editName) {
        const savedKey = saved['id_' + editId] || saved['name_' + editName];
        if (savedKey && document.getElementById('catIconSelect')) {
            document.getElementById('catIconSelect').value = savedKey;
        }
    }
});

function openCatModal() {
    document.getElementById('catModal').classList.add('open');
}
function closeCatModal() {
    <?php if ($edit): ?>
        window.location.href = 'index.php?page=categories';
    <?php else: ?>
        document.getElementById('catModal').classList.remove('open');
    <?php endif; ?>
}
</script>