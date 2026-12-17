<?php
class CategoryController extends BaseController {
    public function categories(): void {
        $uid=$_SESSION['user_id'];$this->post();
        if(isset($_POST['save_category'])){$id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$type=$_POST['type']==='income'?'income':'expense';$color=$_POST['color']??'#4c9b7a';if($name==='')flash('error','Nhập tên danh mục.');elseif($id){$this->pdo->prepare('UPDATE categories SET name=?,type=?,color=? WHERE id=? AND user_id=?')->execute([$name,$type,$color,$id,$uid]);flash('success','Đã cập nhật danh mục.');}else{$this->pdo->prepare('INSERT INTO categories(user_id,name,type,color) VALUES(?,?,?,?)')->execute([$uid,$name,$type,$color]);flash('success','Đã thêm danh mục.');}redirect('index.php?page=categories');}
        if(isset($_POST['delete_category'])){$id=(int)$_POST['id'];$st=$this->pdo->prepare('SELECT COUNT(*) FROM transactions WHERE category_id=? AND user_id=?');$st->execute([$id,$uid]);if($st->fetchColumn())flash('error','Danh mục đang được giao dịch sử dụng, không thể xóa.');else{$this->pdo->prepare('DELETE FROM categories WHERE id=? AND user_id=?')->execute([$id,$uid]);flash('success','Đã xóa danh mục.');}redirect('index.php?page=categories');}
        $st=$this->pdo->prepare('SELECT * FROM categories WHERE user_id=? ORDER BY type,name');$st->execute([$uid]);$categories=$st->fetchAll();$edit=null;if(isset($_GET['edit'])){$st=$this->pdo->prepare('SELECT * FROM categories WHERE id=? AND user_id=?');$st->execute([(int)$_GET['edit'],$uid]);$edit=$st->fetch();}$this->layout('Danh mục','danh_muc',compact('categories','edit'));
    }

}
