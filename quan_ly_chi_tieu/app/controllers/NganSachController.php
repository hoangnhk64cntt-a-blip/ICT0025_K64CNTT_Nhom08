<?php
class BudgetController extends BaseController {
    public function budgets(): void {
        $uid=$_SESSION['user_id'];$this->post();$month=$_GET['month']??date('Y-m');
        if(isset($_POST['save_budget'])){$id=(int)($_POST['id']??0);$cat=(int)$_POST['category_id'];$limit=(float)$_POST['limit_amount'];$m=$_POST['month']??date('Y-m');if($limit<=0)flash('error','Hạn mức phải lớn hơn 0.');elseif($id)$this->pdo->prepare('UPDATE budgets SET category_id=?,month=?,limit_amount=? WHERE id=? AND user_id=?')->execute([$cat,$m,$limit,$id,$uid]);else $this->pdo->prepare('INSERT INTO budgets(user_id,category_id,month,limit_amount) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE limit_amount=VALUES(limit_amount)')->execute([$uid,$cat,$m,$limit]);flash('success','Đã lưu ngân sách.');redirect('index.php?page=budgets&month='.$m);}
        if(isset($_POST['delete_budget'])){$this->pdo->prepare('DELETE FROM budgets WHERE id=? AND user_id=?')->execute([(int)$_POST['id'],$uid]);flash('success','Đã xóa ngân sách.');redirect('index.php?page=budgets');}
        $st=$this->pdo->prepare("SELECT b.*,c.name category_name,c.color,COALESCE((SELECT SUM(t.amount) FROM transactions t WHERE t.user_id=b.user_id AND t.category_id=b.category_id AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=b.month),0) spent FROM budgets b JOIN categories c ON c.id=b.category_id WHERE b.user_id=? AND b.month=? ORDER BY c.name");$st->execute([$uid,$month]);$budgets=$st->fetchAll();$st=$this->pdo->prepare("SELECT * FROM categories WHERE user_id=? AND type='expense'");$st->execute([$uid]);$categories=$st->fetchAll();$edit=null;if(isset($_GET['edit'])){$st=$this->pdo->prepare('SELECT * FROM budgets WHERE id=? AND user_id=?');$st->execute([(int)$_GET['edit'],$uid]);$edit=$st->fetch();}$this->layout('Ngân sách','ngan_sach',compact('budgets','categories','month','edit'));
    }

}
