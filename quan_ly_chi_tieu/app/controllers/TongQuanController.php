<?php
class DashboardController extends BaseController {
    public function dashboard(): void {
        $uid=$_SESSION['user_id']; $month=$_GET['month']??date('Y-m');
        $st=$this->pdo->prepare("SELECT type,COALESCE(SUM(amount),0) total FROM transactions WHERE user_id=? AND DATE_FORMAT(transaction_date,'%Y-%m')=? GROUP BY type"); $st->execute([$uid,$month]); $tot=['income'=>0,'expense'=>0]; foreach($st as $r)$tot[$r['type']]=$r['total'];
        $st=$this->pdo->prepare('SELECT COALESCE(SUM(balance),0) FROM wallets WHERE user_id=?'); $st->execute([$uid]); $balance=$st->fetchColumn();
        $st=$this->pdo->prepare("SELECT DATE_FORMAT(transaction_date,'%m/%Y') label, type, SUM(amount) total FROM transactions WHERE user_id=? AND transaction_date>=DATE_SUB(CURDATE(),INTERVAL 5 MONTH) GROUP BY YEAR(transaction_date),MONTH(transaction_date),type ORDER BY YEAR(transaction_date),MONTH(transaction_date)"); $st->execute([$uid]); $chart=$st->fetchAll();
        $st=$this->pdo->prepare('SELECT t.*,w.name wallet_name,c.name category_name FROM transactions t LEFT JOIN wallets w ON t.wallet_id=w.id LEFT JOIN categories c ON t.category_id=c.id WHERE t.user_id=? ORDER BY transaction_date DESC,t.id DESC LIMIT 7'); $st->execute([$uid]); $recent=$st->fetchAll();
        $st=$this->pdo->prepare("SELECT c.name,SUM(t.amount) total,c.color FROM transactions t JOIN categories c ON c.id=t.category_id WHERE t.user_id=? AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=? GROUP BY c.id ORDER BY total DESC LIMIT 7"); $st->execute([$uid,$month]); $byCategory=$st->fetchAll();
        $st=$this->pdo->prepare("SELECT b.limit_amount,b.month,c.name category_name,c.color,COALESCE((SELECT SUM(t.amount) FROM transactions t WHERE t.user_id=b.user_id AND t.category_id=b.category_id AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=b.month),0) spent FROM budgets b JOIN categories c ON c.id=b.category_id WHERE b.user_id=? AND b.month=? ORDER BY c.name LIMIT 5"); $st->execute([$uid,$month]); $dashboardBudgets=$st->fetchAll();
        $this->layout('Tổng quan','tong_quan',compact('month','tot','balance','chart','recent','byCategory','dashboardBudgets'));
    }

}
