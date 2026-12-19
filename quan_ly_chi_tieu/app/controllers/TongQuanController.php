<?php
class DashboardController extends BaseController {
    public function dashboard(): void {
        $uid=$_SESSION['user_id']; $month=$_GET['month']??date('Y-m');
        $st=$this->pdo->prepare("SELECT type,COALESCE(SUM(amount),0) total FROM transactions WHERE user_id=? AND DATE_FORMAT(transaction_date,'%Y-%m')=? GROUP BY type"); $st->execute([$uid,$month]); $tot=['income'=>0,'expense'=>0]; foreach($st as $r)$tot[$r['type']]=$r['total'];
        $st=$this->pdo->prepare('SELECT COALESCE(SUM(balance),0) FROM wallets WHERE user_id=?'); $st->execute([$uid]); $balance=$st->fetchColumn();
        $chartMonth = preg_match('/^\d{4}-\d{2}$/', $month) ? $month : date('Y-m');
        $monthStart = DateTime::createFromFormat('Y-m-d', $chartMonth . '-01');
        if (!$monthStart) {
            $monthStart = new DateTime(date('Y-m-01'));
        }
        $monthStart->setTime(0, 0, 0);
        $monthEnd = (clone $monthStart)->modify('last day of this month');

        $st=$this->pdo->prepare("SELECT DATE_FORMAT(transaction_date,'%d/%m') label, DATE(transaction_date) sort_date, type, SUM(amount) total FROM transactions WHERE user_id=? AND transaction_date>=? AND transaction_date<=? GROUP BY DATE(transaction_date),type ORDER BY sort_date,type"); $st->execute([$uid,$monthStart->format('Y-m-d'),$monthEnd->format('Y-m-d')]);
        $dailyTotals=$st->fetchAll();

        $chart=[];
        for ($date=(clone $monthStart); $date <= $monthEnd; $date->modify('+1 day')) {
            $label=$date->format('d/m');
            $chart[]=['label'=>$label,'type'=>'income','total'=>0];
            $chart[]=['label'=>$label,'type'=>'expense','total'=>0];
        }
        $chartIndex=[];
        foreach ($chart as $index=>$row) {
            $chartIndex[$row['label'].'|'.$row['type']]=$index;
        }
        foreach ($dailyTotals as $row) {
            $key=$row['label'].'|'.$row['type'];
            if (isset($chartIndex[$key])) {
                $chart[$chartIndex[$key]]['total']=$row['total'];
            }
        }
        $st=$this->pdo->prepare('SELECT t.*,w.name wallet_name,c.name category_name FROM transactions t LEFT JOIN wallets w ON t.wallet_id=w.id LEFT JOIN categories c ON t.category_id=c.id WHERE t.user_id=? ORDER BY transaction_date DESC,t.id DESC LIMIT 7'); $st->execute([$uid]); $recent=$st->fetchAll();
        $st=$this->pdo->prepare("SELECT c.name,SUM(t.amount) total,c.color FROM transactions t JOIN categories c ON c.id=t.category_id WHERE t.user_id=? AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=? GROUP BY c.id ORDER BY total DESC LIMIT 7"); $st->execute([$uid,$month]); $byCategory=$st->fetchAll();
        $st=$this->pdo->prepare("SELECT b.limit_amount,b.month,c.name category_name,c.color,COALESCE((SELECT SUM(t.amount) FROM transactions t WHERE t.user_id=b.user_id AND t.category_id=b.category_id AND t.type='expense' AND DATE_FORMAT(t.transaction_date,'%Y-%m')=b.month),0) spent FROM budgets b JOIN categories c ON c.id=b.category_id WHERE b.user_id=? AND b.month=? ORDER BY c.name LIMIT 5"); $st->execute([$uid,$month]); $dashboardBudgets=$st->fetchAll();
        $this->layout('Tổng quan','tong_quan',compact('month','tot','balance','chart','recent','byCategory','dashboardBudgets'));
    }

}
