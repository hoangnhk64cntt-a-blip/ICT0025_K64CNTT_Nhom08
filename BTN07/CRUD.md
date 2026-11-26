# Kết quả thảo luận: CRUD

## 1. CRUD là gì?

CRUD là bốn thao tác cơ bản để quản lý dữ liệu:

| Thao tác | Ý nghĩa | Câu lệnh SQL thường dùng |
|---|---|---|
| Create | Tạo bản ghi mới | `INSERT` |
| Read | Đọc hoặc tìm bản ghi | `SELECT` |
| Update | Cập nhật bản ghi | `UPDATE` |
| Delete | Xóa bản ghi | `DELETE` |

## 2. CRUD trong BTNHOM

BTN06 là ứng dụng PHP ghi chép giao dịch thu/chi. Bảng `giaodich` trong
`giaodich.sql` lưu danh mục, ví tiền, phạm vi giao dịch, số tiền, ngày, ghi chú,
thời điểm tạo và trạng thái xóa (`deleted_at`).

| Thao tác | Cách ứng dụng BTN06 thực hiện |
|---|---|
| **Create** | Biểu mẫu gửi `POST` với `btn_luu`. Sau khi kiểm tra danh mục, số tiền, phạm vi và ví, câu lệnh `INSERT` thêm giao dịch; ngày được gán bằng `CURRENT_DATE`. |
| **Read** | `SELECT` kết hợp `giaodich` với `danhmuc` để hiển thị lịch sử. Màn hình chính chỉ lấy bản ghi có `deleted_at IS NULL`; màn hình thùng rác lấy bản ghi có `deleted_at IS NOT NULL`. |
| **Update** | Chọn **Sửa** để nạp giao dịch đang hoạt động vào biểu mẫu; gửi `edit_id` để cập nhật danh mục, phạm vi, số tiền và ghi chú bằng `UPDATE`. |
| **Delete** | Chọn **Xóa** để ghi thời điểm vào `deleted_at`, không xóa vật lý. Bản ghi được chuyển khỏi lịch sử chính và xuất hiện trong thùng rác. |
| **Restore** | Trong thùng rác, chọn **Khôi phục** để đặt `deleted_at = NULL`; giao dịch trở lại lịch sử chính. Khôi phục là thao tác bổ sung cho CRUD. |

## 3. Kiểm tra dữ liệu và kết quả hiển thị

Trước khi lưu, `index.php` kiểm tra:

- Danh mục và số tiền không được để trống; danh mục phải thuộc danh sách đã
  tải từ cơ sở dữ liệu.
- Số tiền phải là số lớn hơn 0.
- Phạm vi phải là `ca_nhan` hoặc `gia_dinh`.
- Phải có ví tiền để gắn vào giao dịch.

Các thao tác ghi dùng PDO `prepare` và tham số truy vấn. Lịch sử hiển thị dấu
`+` cho khoản thu, dấu `-` cho khoản chi; ghi chú và tên danh mục được escape
bằng `htmlspecialchars`. Khi không có dữ liệu, trang hiển thị trạng thái rỗng.

## 4. Nhận xét

Trong BTNHOM, CRUD tập trung vào giao dịch và được xử lý trong một tệp PHP:
`index.php` vừa nhận yêu cầu, kiểm tra dữ liệu, chạy SQL, vừa tạo HTML. Các
đường dẫn xóa và khôi phục hiện được gọi bằng `GET`; đây là cách triển khai
đang có trong bài, không phải khuyến nghị cho ứng dụng triển khai thực tế. Khi
mở rộng, nên dùng yêu cầu `POST`/`DELETE` phù hợp, kiểm tra quyền và chống gửi
yêu cầu giả mạo.

CRUD chỉ mô tả thao tác trên dữ liệu; bản thân nó không có nghĩa ứng dụng đã
có REST API hoặc được tổ chức theo MVC.
