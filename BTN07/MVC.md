# Kết quả thảo luận: MVC

## 1. MVC là gì?

MVC (Model–View–Controller) chia ứng dụng thành ba phần có trách nhiệm riêng:

- **Model** quản lý dữ liệu và các quy tắc nghiệp vụ.
- **View** trình bày dữ liệu và giao diện cho người dùng.
- **Controller** nhận request, điều phối xử lý qua Model và chọn View hoặc
  response phù hợp.

Luồng tổng quát: trình duyệt gửi yêu cầu → Controller xử lý → Model đọc/ghi dữ
liệu khi cần → Controller trả dữ liệu cho View → View hiển thị kết quả.

## 2. Đối chiếu với BTNHOM

BTN06 chưa được tách thành cấu trúc MVC. Phần lớn xử lý nằm trong
`index.php`: kết nối PDO, đọc `$_GET`/`$_POST`, kiểm tra dữ liệu, chạy SQL và
render HTML. `style.css` chỉ đảm nhiệm định dạng giao diện, không phải toàn bộ
View theo nghĩa tách lớp MVC.

| Thành phần MVC | Trách nhiệm trong một thiết kế tách lớp | Vị trí tương ứng hiện tại trong BTNHOM |
|---|---|---|
| **Model** | Truy vấn `giaodich`, danh mục, ví; thực hiện tạo/sửa/xóa mềm/khôi phục | Các câu `SELECT`, `INSERT`, `UPDATE` và thao tác PDO đang viết trực tiếp trong `index.php`; chưa có model riêng |
| **View** | Form giao dịch, lịch sử, thùng rác, trạng thái rỗng | Các khối HTML/PHP ở cuối `index.php`; CSS nằm trong `style.css` |
| **Controller** | Nhận thao tác thêm/sửa/xóa/khôi phục, kiểm tra đầu vào, chọn dữ liệu cần hiển thị | Các nhánh `$_GET['action']`, `$_GET['view']`, `$_POST['btn_luu']` và truy vấn trong `index.php` |

Có thể xem những đoạn code đó là phần đảm nhiệm vai trò gần với Model, View,
Controller, nhưng không nên kết luận BTN06 đã áp dụng MVC chỉ vì có đủ ba loại
trách nhiệm trong cùng một tệp.

## 3. Cấu trúc tham khảo nếu tách MVC

```text
app/
  Controllers/
    TransactionController.php
  Models/
    Transaction.php
  Views/
    transactions/
      index.php
      trash.php
      form.php
public/
  index.php
config/
  database.php
```

Trong cấu trúc này:

1. `public/index.php` nhận URL và chuyển request đến `TransactionController`.
2. Controller kiểm tra dữ liệu, gọi Model và chọn trang lịch sử hoặc thùng rác.
3. Model dùng PDO prepared statements để thao tác với bảng `giaodich`.
4. View chỉ nhận dữ liệu đã chuẩn bị và hiển thị biểu mẫu/bảng giao dịch.

Đây là hướng tổ chức đề xuất cho BTN06, không phải các tệp hiện có. Khi tách,
cần giữ nguyên các quy tắc: số tiền lớn hơn 0, danh mục và phạm vi hợp lệ, xóa
mềm, khôi phục được bản ghi và escape dữ liệu khi hiển thị.

## 4. Lợi ích

MVC giúp mỗi phần có phạm vi trách nhiệm rõ ràng, thuận tiện bảo trì và kiểm
thử. Với BTN06, tách phần truy vấn khỏi HTML sẽ giúp thay đổi giao diện mà ít
ảnh hưởng xử lý dữ liệu, đồng thời giúp kiểm thử các quy tắc giao dịch độc lập.
Với ứng dụng nhỏ, nên tách từng bước thay vì thêm nhiều lớp không cần thiết.
