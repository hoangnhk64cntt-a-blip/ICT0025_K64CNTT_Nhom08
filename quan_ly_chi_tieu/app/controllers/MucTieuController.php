<?php
class GoalController extends BaseController {
    public function goals(): void {
        $uid=$_SESSION['user_id'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['ajax_action'] ?? '') === 'quick_save_goal') {
            header('Content-Type: application/json; charset=utf-8');
            if (!hash_equals($_SESSION['_csrf'] ?? '', $_POST['_csrf'] ?? '')) {
                http_response_code(419);
                echo json_encode(['ok' => false, 'message' => 'Phiên làm việc hết hạn.']);
                exit;
            }
            $goalId = (int)($_POST['goal_id'] ?? 0);
            $addAmount = (float)($_POST['add_amount'] ?? 0);
            if ($goalId <= 0 || $addAmount <= 0) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'message' => 'Số tiền nạp thêm phải lớn hơn 0.']);
                exit;
            }
            $st = $this->pdo->prepare('SELECT * FROM goals WHERE id=? AND user_id=?');
            $st->execute([$goalId, $uid]);
            $goal = $st->fetch();
            if (!$goal) {
                http_response_code(404);
                echo json_encode(['ok' => false, 'message' => 'Không tìm thấy mục tiêu.']);
                exit;
            }
            $newSaved = (float)$goal['saved_amount'] + $addAmount;
            $this->pdo->prepare('UPDATE goals SET saved_amount=? WHERE id=? AND user_id=?')->execute([$newSaved, $goalId, $uid]);

            $target = (float)$goal['target_amount'];
            $pct = $target > 0 ? round(($newSaved / $target) * 100) : 0;
            echo json_encode([
                'ok' => true,
                'message' => 'Đã nạp thêm ' . money($addAmount) . ' vào mục tiêu!',
                'saved_formatted' => money($newSaved),
                'pct' => $pct,
                'bar_width' => min(100, max(0, $pct))
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $this->post();
        if(isset($_POST['save_goal'])){$id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$target=(float)$_POST['target_amount'];$saved=(float)$_POST['saved_amount'];$due=$_POST['due_date']?:null;$color=$_POST['color']??'#6e9fb5';if($name===''||$target<=0)flash('error','Vui lòng nhập tên và số tiền mục tiêu hợp lệ.');elseif($id)$this->pdo->prepare('UPDATE goals SET name=?,target_amount=?,saved_amount=?,due_date=?,color=? WHERE id=? AND user_id=?')->execute([$name,$target,$saved,$due,$color,$id,$uid]);else$this->pdo->prepare('INSERT INTO goals(user_id,name,target_amount,saved_amount,due_date,color) VALUES(?,?,?,?,?,?)')->execute([$uid,$name,$target,$saved,$due,$color]);flash('success','Đã lưu mục tiêu.');redirect('index.php?page=goals');}
        if(isset($_POST['delete_goal'])){$this->pdo->prepare('DELETE FROM goals WHERE id=? AND user_id=?')->execute([(int)$_POST['id'],$uid]);flash('success','Đã xóa mục tiêu.');redirect('index.php?page=goals');}
        $st=$this->pdo->prepare('SELECT * FROM goals WHERE user_id=? ORDER BY id DESC');$st->execute([$uid]);$goals=$st->fetchAll();$edit=null;if(isset($_GET['edit'])){$st=$this->pdo->prepare('SELECT * FROM goals WHERE id=? AND user_id=?');$st->execute([(int)$_GET['edit'],$uid]);$edit=$st->fetch();}$this->layout('Mục tiêu tiết kiệm','muc_tieu',compact('goals','edit'));
    }

}
