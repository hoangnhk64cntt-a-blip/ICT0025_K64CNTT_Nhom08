<?php
class TransactionController extends BaseController {
    public function transactions(): void {
        $uid=$_SESSION['user_id']; $this->post();
        if(isset($_POST['save_transaction'])) {
            $id=(int)($_POST['id']??0); $type=$_POST['type']==='income'?'income':'expense'; $wallet=(int)$_POST['wallet_id']; $cat=(int)$_POST['category_id']; $amount=(float)($_POST['amount']??0); $date=$_POST['transaction_date']??date('Y-m-d'); $desc=trim($_POST['description']??''); $note=trim($_POST['note']??'');
            $w=$this->pdo->prepare('SELECT id FROM wallets WHERE id=? AND user_id=?');$w->execute([$wallet,$uid]); $c=$this->pdo->prepare('SELECT id FROM categories WHERE id=? AND user_id=? AND type=?');$c->execute([$cat,$uid,$type]);
            if($amount<=0 || !$w->fetch() || !$c->fetch()) flash('error','Vui lòng kiểm tra số tiền, ví và danh mục.');
            else {
                try {
                    $this->pdo->beginTransaction();
                    $delta = $type === 'income' ? $amount : -$amount;
                    if($id){
                        $oldSt=$this->pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=? FOR UPDATE');$oldSt->execute([$id,$uid]);$old=$oldSt->fetch();
                        if(!$old) throw new RuntimeException('Không tìm thấy giao dịch cần sửa.');
                        $oldDelta=$old['type']==='income'?(float)$old['amount']:-((float)$old['amount']);
                        $this->pdo->prepare('UPDATE wallets SET balance=balance-? WHERE id=? AND user_id=?')->execute([$oldDelta,$old['wallet_id'],$uid]);
                        $this->pdo->prepare('UPDATE wallets SET balance=balance+? WHERE id=? AND user_id=?')->execute([$delta,$wallet,$uid]);
                        $this->pdo->prepare('UPDATE transactions SET wallet_id=?,category_id=?,type=?,amount=?,transaction_date=?,description=?,note=? WHERE id=? AND user_id=?')->execute([$wallet,$cat,$type,$amount,$date,$desc,$note,$id,$uid]);
                        flash('success','Đã cập nhật giao dịch và số dư ví.');
                    } else {
                        $this->pdo->prepare('UPDATE wallets SET balance=balance+? WHERE id=? AND user_id=?')->execute([$delta,$wallet,$uid]);
                        $this->pdo->prepare('INSERT INTO transactions(user_id,wallet_id,category_id,type,amount,transaction_date,description,note) VALUES(?,?,?,?,?,?,?,?)')->execute([$uid,$wallet,$cat,$type,$amount,$date,$desc,$note]);
                        flash('success','Đã thêm giao dịch và cập nhật số dư ví.');
                    }
                    $this->pdo->commit();
                } catch(Throwable $ex) { if($this->pdo->inTransaction())$this->pdo->rollBack(); flash('error','Không thể lưu giao dịch: '.$ex->getMessage()); }
            }
            redirect('index.php?page=transactions');
        }
        if(isset($_POST['delete_transaction'])) {
            $this->pdo->beginTransaction();
            try {$st=$this->pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=? FOR UPDATE');$st->execute([(int)$_POST['id'],$uid]);$old=$st->fetch();if($old){$delta=$old['type']==='income'?-(float)$old['amount']:(float)$old['amount'];$this->pdo->prepare('UPDATE wallets SET balance=balance+? WHERE id=? AND user_id=?')->execute([$delta,$old['wallet_id'],$uid]);$this->pdo->prepare('DELETE FROM transactions WHERE id=? AND user_id=?')->execute([$old['id'],$uid]);}$this->pdo->commit();flash('success','Đã xóa giao dịch và hoàn lại số dư ví.');}catch(Throwable $ex){if($this->pdo->inTransaction())$this->pdo->rollBack();flash('error','Không thể xóa giao dịch.');}
            redirect('index.php?page=transactions');
        }
        $type=$_GET['type']??'';$wallet=(int)($_GET['wallet']??0);$q=trim($_GET['q']??'');$from=$_GET['from']??'';$to=$_GET['to']??'';
        $sql='SELECT t.*,w.name wallet_name,c.name category_name FROM transactions t JOIN wallets w ON w.id=t.wallet_id JOIN categories c ON c.id=t.category_id WHERE t.user_id=?';$args=[$uid];
        if(in_array($type,['income','expense'],true)){$sql.=' AND t.type=?';$args[]=$type;} if($wallet){$sql.=' AND t.wallet_id=?';$args[]=$wallet;} if($q!==''){$sql.=' AND (t.description LIKE ? OR t.note LIKE ?)';$args[]="%$q%";$args[]="%$q%";} if($from){$sql.=' AND t.transaction_date>=?';$args[]=$from;} if($to){$sql.=' AND t.transaction_date<=?';$args[]=$to;}
        $sql.=' ORDER BY t.transaction_date DESC,t.id DESC';$st=$this->pdo->prepare($sql);$st->execute($args);$transactions=$st->fetchAll();
        $wallets=$this->pdo->prepare('SELECT * FROM wallets WHERE user_id=? ORDER BY id');$wallets->execute([$uid]);$wallets=$wallets->fetchAll();$cats=$this->pdo->prepare('SELECT * FROM categories WHERE user_id=? ORDER BY name');$cats->execute([$uid]);$categories=$cats->fetchAll();
        $edit=null;if(isset($_GET['edit'])){$st=$this->pdo->prepare('SELECT * FROM transactions WHERE id=? AND user_id=?');$st->execute([(int)$_GET['edit'],$uid]);$edit=$st->fetch();}
        $this->layout('Giao dịch','giao_dich',compact('transactions','wallets','categories','edit','type','wallet','q','from','to'));
    }

}
