<?php
class ReportController extends BaseController {
    public function reports(): void {
        $uid=$_SESSION['user_id'];
        $this->post();
        $month=$_GET['month']??date('Y-m');

        // 1. Tải file CSV mẫu (UTF-8 BOM - cột id để trống khi thêm mới)
        if (isset($_GET['download_sample'])) {
            $wSt = $this->pdo->prepare('SELECT name FROM wallets WHERE user_id=? ORDER BY id LIMIT 1'); $wSt->execute([$uid]);
            $sampleWallet = $wSt->fetchColumn() ?: 'Tiền mặt';
            $cSt = $this->pdo->prepare("SELECT name FROM categories WHERE user_id=? AND type='expense' ORDER BY id LIMIT 1"); $cSt->execute([$uid]);
            $sampleExpCat = $cSt->fetchColumn() ?: 'Ăn uống';
            $cSt2 = $this->pdo->prepare("SELECT name FROM categories WHERE user_id=? AND type='income' ORDER BY id LIMIT 1"); $cSt2->execute([$uid]);
            $sampleIncCat = $cSt2->fetchColumn() ?: 'Lương';

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="mau_nhap_du_lieu.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id', 'type', 'wallet_name', 'category_name', 'amount', 'transaction_date', 'description', 'note']);
            fputcsv($out, ['', 'expense', $sampleWallet, $sampleExpCat, '55000', $month . '-05', 'Ăn trưa văn phòng', 'Dữ liệu mẫu']);
            fputcsv($out, ['', 'income', $sampleWallet, $sampleIncCat, '15000000', $month . '-10', 'Lương tháng này', 'Dữ liệu mẫu']);
            fclose($out);
            exit;
        }

        // 2. Nhập CSV UTF-8 (có cột id -> cập nhật giao dịch cũ; không có id -> thêm mới)
        if (isset($_POST['import_csv'])) {
            if (empty($_FILES['csv_file']['tmp_name']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
                flash('error', 'Vui lòng chọn tệp CSV hợp lệ để nhập.');
                redirect('index.php?page=reports&month=' . urlencode($month));
            }
            $ext = strtolower(pathinfo($_FILES['csv_file']['name'], PATHINFO_EXTENSION));
            if ($ext !== 'csv') {
                flash('error', 'Chỉ chấp nhận tệp định dạng .csv.');
                redirect('index.php?page=reports&month=' . urlencode($month));
            }

            $raw = file_get_contents($_FILES['csv_file']['tmp_name']);
            if ($raw === false || trim($raw) === '') {
                flash('error', 'Tệp CSV rỗng hoặc không thể đọc.');
                redirect('index.php?page=reports&month=' . urlencode($month));
            }

            if (str_starts_with($raw, "\xFF\xFE")) {
                $raw = mb_convert_encoding(substr($raw, 2), 'UTF-8', 'UTF-16LE');
            } elseif (str_starts_with($raw, "\xFE\xFF")) {
                $raw = mb_convert_encoding(substr($raw, 2), 'UTF-8', 'UTF-16BE');
            } elseif (str_starts_with($raw, "\xEF\xBB\xBF")) {
                $raw = substr($raw, 3);
            }

            $lines = preg_split('/\r\n|\r|\n/', $raw);
            $firstLine = '';
            foreach ($lines as $l) {
                if (trim($l) !== '') { $firstLine = $l; break; }
            }

            $counts = [
                "\t" => substr_count($firstLine, "\t"),
                ';'  => substr_count($firstLine, ';'),
                ','  => substr_count($firstLine, ',')
            ];
            arsort($counts);
            $delimiter = array_key_first($counts);

            $header = str_getcsv($firstLine, $delimiter);
            if (!$header || count($header) < 5) {
                flash('error', 'Cấu trúc tệp CSV không đúng định dạng mẫu.');
                redirect('index.php?page=reports&month=' . urlencode($month));
            }

            // Kiểm tra tệp có cột id ở vị trí đầu tiên hay không
            $hasIdCol = (mb_strtolower(trim($header[0] ?? ''), 'UTF-8') === 'id');
            $offset = $hasIdCol ? 1 : 0;

            $wMap = [];
            $stW = $this->pdo->prepare('SELECT id, name FROM wallets WHERE user_id=?'); $stW->execute([$uid]);
            foreach ($stW as $w) $wMap[mb_strtolower(trim($w['name']), 'UTF-8')] = (int)$w['id'];

            $cMap = [];
            $stC = $this->pdo->prepare('SELECT id, name, type FROM categories WHERE user_id=?'); $stC->execute([$uid]);
            foreach ($stC as $c) $cMap[$c['type'] . '|' . mb_strtolower(trim($c['name']), 'UTF-8')] = (int)$c['id'];

            $findTx = $this->pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=? FOR UPDATE');
            $updTx  = $this->pdo->prepare('UPDATE transactions SET wallet_id=?,category_id=?,type=?,amount=?,transaction_date=?,description=?,note=? WHERE id=? AND user_id=?');
            $dupSt  = $this->pdo->prepare('SELECT id FROM transactions WHERE user_id=? AND wallet_id=? AND category_id=? AND type=? AND amount=? AND transaction_date=? AND description=? LIMIT 1');
            $insTx  = $this->pdo->prepare('INSERT INTO transactions(user_id,wallet_id,category_id,type,amount,transaction_date,description,note) VALUES(?,?,?,?,?,?,?,?)');
            $updWl  = $this->pdo->prepare('UPDATE wallets SET balance=balance+? WHERE id=? AND user_id=?');

            $imported = 0; $updated = 0; $unchanged = 0; $duplicates = 0; $errors = []; $rowNum = 0; $skippedHeader = false;
            $this->pdo->beginTransaction();
            try {
                foreach ($lines as $line) {
                    $rowNum++;
                    if (trim($line) === '') continue;
                    if (!$skippedHeader) { $skippedHeader = true; continue; }

                    $row = str_getcsv($line, $delimiter);
                    if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;

                    $txId    = $hasIdCol ? (int)trim($row[0] ?? '0') : 0;
                    $rType   = mb_strtolower(trim($row[$offset] ?? ''), 'UTF-8');
                    $rWallet = mb_strtolower(trim($row[$offset + 1] ?? ''), 'UTF-8');
                    $rCat    = mb_strtolower(trim($row[$offset + 2] ?? ''), 'UTF-8');
                    $rAmount = (float)str_replace([',', ' '], '', $row[$offset + 3] ?? '0');
                    $rDate   = trim($row[$offset + 4] ?? '');
                    $rDesc   = trim($row[$offset + 5] ?? '');
                    $rNote   = trim($row[$offset + 6] ?? '');

                    if (in_array($rType, ['thu', 'thu nhập', 'income'], true)) $rType = 'income';
                    elseif (in_array($rType, ['chi', 'chi tiêu', 'expense'], true)) $rType = 'expense';
                    else { $errors[] = "Dòng $rowNum: Loại không hợp lệ ('" . ($row[$offset] ?? '') . "')."; continue; }

                    $walletId = $wMap[$rWallet] ?? 0;
                    if (!$walletId) { $errors[] = "Dòng $rowNum: Không tìm thấy ví '" . ($row[$offset + 1] ?? '') . "'."; continue; }

                    $catId = $cMap[$rType . '|' . $rCat] ?? 0;
                    if (!$catId) { $errors[] = "Dòng $rowNum: Danh mục '" . ($row[$offset + 2] ?? '') . "' không tồn tại hoặc sai loại."; continue; }

                    if ($rAmount <= 0) { $errors[] = "Dòng $rowNum: Số tiền phải lớn hơn 0."; continue; }
                    $dt = DateTime::createFromFormat('Y-m-d', $rDate) ?: DateTime::createFromFormat('d/m/Y', $rDate) ?: DateTime::createFromFormat('m/d/Y', $rDate);
                    if (!$dt) { $errors[] = "Dòng $rowNum: Ngày '$rDate' sai định dạng (YYYY-MM-DD)."; continue; }
                    $normDate = $dt->format('Y-m-d');

                    // Nếu có ID -> cập nhật bản ghi cũ
                    if ($txId > 0) {
                        $findTx->execute([$txId, $uid]);
                        $old = $findTx->fetch();
                        if (!$old) {
                            $errors[] = "Dòng $rowNum: Không tìm thấy giao dịch ID #$txId để cập nhật.";
                            continue;
                        }
                        if ((int)$old['wallet_id'] === $walletId && (int)$old['category_id'] === $catId && $old['type'] === $rType
                            && (float)$old['amount'] === $rAmount && $old['transaction_date'] === $normDate
                            && (string)$old['description'] === $rDesc && (string)($old['note'] ?? '') === $rNote) {
                            $unchanged++;
                            continue;
                        }
                        $oldDelta = $old['type'] === 'income' ? (float)$old['amount'] : -((float)$old['amount']);
                        $newDelta = $rType === 'income' ? $rAmount : -$rAmount;
                        $updWl->execute([-$oldDelta, $old['wallet_id'], $uid]);
                        $updWl->execute([$newDelta, $walletId, $uid]);
                        $updTx->execute([$walletId, $catId, $rType, $rAmount, $normDate, $rDesc, $rNote, $txId, $uid]);
                        $updated++;
                        continue;
                    }

                    // Nếu không có ID -> kiểm tra trùng và thêm mới
                    $dupSt->execute([$uid, $walletId, $catId, $rType, $rAmount, $normDate, $rDesc]);
                    if ($dupSt->fetch()) { $duplicates++; continue; }

                    $insTx->execute([$uid, $walletId, $catId, $rType, $rAmount, $normDate, $rDesc, $rNote]);
                    $delta = $rType === 'income' ? $rAmount : -$rAmount;
                    $updWl->execute([$delta, $walletId, $uid]);
                    $imported++;
                }
                $this->pdo->commit();
            } catch (Throwable $ex) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                flash('error', 'Lỗi khi nhập CSV: ' . $ex->getMessage());
                redirect('index.php?page=reports&month=' . urlencode($month));
            }

            $parts = [];
            if ($imported > 0) $parts[] = "Thêm mới $imported bản ghi.";
            if ($updated > 0) $parts[] = "Cập nhật $updated bản ghi.";
            if ($unchanged > 0) $parts[] = "Giữ nguyên $unchanged dòng không đổi.";
            if ($duplicates > 0) $parts[] = "Bỏ qua $duplicates dòng trùng lặp.";
            $msg = $parts ? implode(' ', $parts) : 'Không có dữ liệu mới nào được thay đổi.';

            if ($errors) {
                $detail = implode(' | ', array_slice($errors, 0, 3)) . (count($errors) > 3 ? ' ...' : '');
                flash(($imported + $updated) > 0 ? 'success' : 'error', "$msg Có " . count($errors) . " dòng lỗi: $detail");
            } else {
                flash('success', $msg);
            }
            redirect('index.php?page=reports&month=' . urlencode($month));
        }

        $st=$this->pdo->prepare("SELECT type,SUM(amount) total FROM transactions WHERE user_id=? AND DATE_FORMAT(transaction_date,'%Y-%m')=? GROUP BY type");$st->execute([$uid,$month]);$tot=['income'=>0,'expense'=>0];foreach($st as $r)$tot[$r['type']]=$r['total'];
        $st=$this->pdo->prepare("SELECT c.name,SUM(t.amount) total,c.color FROM transactions t JOIN categories c ON c.id=t.category_id WHERE t.user_id=? AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=? GROUP BY c.id ORDER BY total DESC");$st->execute([$uid,$month]);$categories=$st->fetchAll();
        $st=$this->pdo->prepare('SELECT t.*,c.name category_name,w.name wallet_name FROM transactions t JOIN categories c ON c.id=t.category_id JOIN wallets w ON w.id=t.wallet_id WHERE t.user_id=? AND DATE_FORMAT(t.transaction_date,\'%Y-%m\')=? ORDER BY t.transaction_date');$st->execute([$uid,$month]);$transactions=$st->fetchAll();

        // 3. Xuất CSV báo cáo theo tháng (UTF-8 BOM - kèm cột id để sửa lại dễ dàng)
        if (isset($_GET['export_csv'])) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="bao_cao_' . $month . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['id', 'type', 'wallet_name', 'category_name', 'amount', 'transaction_date', 'description', 'note']);
            foreach ($transactions as $t) {
                fputcsv($out, [
                    $t['id'],
                    $t['type'],
                    $t['wallet_name'],
                    $t['category_name'],
                    (float)$t['amount'],
                    $t['transaction_date'],
                    $t['description'],
                    $t['note'] ?? ''
                ]);
            }
            fclose($out);
            exit;
        }

        $this->layout('Báo cáo','bao_cao',['pdo'=>$this->pdo,'month'=>$month,'tot'=>$tot,'categories'=>$categories,'transactions'=>$transactions]);
    }

}
