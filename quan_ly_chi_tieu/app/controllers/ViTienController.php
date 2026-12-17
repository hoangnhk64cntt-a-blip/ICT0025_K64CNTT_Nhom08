<?php
class WalletController extends BaseController {
    public function wallets(): void {
        $uid=$_SESSION['user_id'];$this->post();
        if(isset($_POST['save_wallet'])){$id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$type=$_POST['type']??'cash';$color=$_POST['color']??'#4c9b7a';$opening=(float)($_POST['opening_balance']??0);if($name==='')flash('error','Nhập tên ví.');elseif($id){$this->pdo->prepare('UPDATE wallets SET name=?,type=?,color=? WHERE id=? AND user_id=?')->execute([$name,$type,$color,$id,$uid]);flash('success','Đã cập nhật ví.');}else{$this->pdo->prepare('INSERT INTO wallets(user_id,name,type,balance,color) VALUES(?,?,?,?,?)')->execute([$uid,$name,$type,$opening,$color]);flash('success','Đã thêm ví.');}redirect('index.php?page=wallets');}
        if(isset($_POST['delete_wallet'])){$id=(int)$_POST['id'];$st=$this->pdo->prepare('SELECT COUNT(*) FROM transactions WHERE wallet_id=? AND user_id=?');$st->execute([$id,$uid]);if($st->fetchColumn()>0)flash('error','Ví đã có giao dịch nên không thể xóa.');else{$this->pdo->prepare('DELETE FROM wallets WHERE id=? AND user_id=?')->execute([$id,$uid]);flash('success','Đã xóa ví.');}redirect('index.php?page=wallets');}
        $st=$this->pdo->prepare('SELECT w.*,COALESCE((SELECT SUM(amount) FROM transactions t WHERE t.wallet_id=w.id AND t.type="income"),0) inc,COALESCE((SELECT SUM(amount) FROM transactions t WHERE t.wallet_id=w.id AND t.type="expense"),0) exp FROM wallets w WHERE w.user_id=? ORDER BY w.id DESC');$st->execute([$uid]);$wallets=$st->fetchAll();$total=array_sum(array_column($wallets,'balance'));$edit=null;if(isset($_GET['edit'])){$st=$this->pdo->prepare('SELECT * FROM wallets WHERE id=? AND user_id=?');$st->execute([(int)$_GET['edit'],$uid]);$edit=$st->fetch();}$this->layout('Ví tiền','vi_tien',compact('wallets','total','edit'));
    }

}
