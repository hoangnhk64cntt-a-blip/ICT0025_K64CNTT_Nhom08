# Kết quả thảo luận: API

## 1. API là gì?

API (Application Programming Interface) là giao diện quy ước để các chương
trình trao đổi dữ liệu hoặc yêu cầu chức năng. Với REST API, client gửi HTTP
request đến endpoint; server xử lý và thường trả dữ liệu JSON cùng mã trạng
thái HTTP. API cho phép nhiều client dùng chung dịch vụ mà không phụ thuộc vào
một trang HTML cụ thể.

## 2. Đối chiếu với BTNHOM

BTN06 là ứng dụng web PHP dùng biểu mẫu HTML. Form thêm/sửa gửi `POST` đến
`index.php`; thao tác xóa/khôi phục hiện dùng liên kết `GET`; máy chủ tạo HTML
và hiển thị thông báo. Mã nguồn hiện **chưa có REST API**, endpoint JSON hay
client riêng gọi API.

Các endpoint dưới đây là thiết kế minh họa dựa trên chức năng giao dịch trong
BTN06, không phải URL đang chạy. Với REST, thao tác xóa nên gửi bằng
`DELETE` (hoặc `POST` cho hành động khôi phục), thay vì dùng liên kết `GET` như
ứng dụng hiện tại.

## 3. Endpoint đề xuất cho giao dịch

| Phương thức | Endpoint đề xuất | Ý nghĩa |
|---|---|---|
| `GET` | `/api/v1/transactions` | Lấy lịch sử, mặc định chỉ gồm giao dịch đang hoạt động |
| `GET` | `/api/v1/transactions/{id}` | Lấy chi tiết một giao dịch |
| `POST` | `/api/v1/transactions` | Tạo giao dịch |
| `PATCH` | `/api/v1/transactions/{id}` | Cập nhật các trường được gửi lên |
| `DELETE` | `/api/v1/transactions/{id}` | Xóa mềm bằng cách đặt `deleted_at` |
| `GET` | `/api/v1/transactions?view=trash` | Xem các giao dịch đã xóa |
| `POST` | `/api/v1/transactions/{id}/restore` | Khôi phục giao dịch (`deleted_at = NULL`) |

Ví dụ request tạo giao dịch (dữ liệu minh họa):

```http
POST /api/v1/transactions
Content-Type: application/json
```

```json
{
  "danh_muc_id": 2,
  "doi_tuong": "ca_nhan",
  "so_tien": 5000,
  "ghi_chu": "Ăn sáng"
}
```

Khi triển khai, server cần kiểm tra danh mục hợp lệ, số tiền lớn hơn 0, phạm vi
`ca_nhan` hoặc `gia_dinh`, và ví tiền tồn tại. BTN06 hiện chọn ví đầu tiên trong
cơ sở dữ liệu và gán ngày giao dịch bằng `CURRENT_DATE`; API nên giữ cùng quy
tắc hoặc công bố rõ nếu thiết kế cho phép client gửi các trường này.

Ví dụ response JSON đề xuất sau khi tạo thành công:

```http
HTTP/1.1 201 Created
Content-Type: application/json
```

```json
{
  "data": {
    "id": 15,
    "danh_muc_id": 2,
    "doi_tuong": "ca_nhan",
    "so_tien": 5000,
    "ghi_chu": "Ăn sáng",
    "deleted_at": null
  }
}
```

## 4. Mã trạng thái và lưu ý

- `200 OK`: đọc hoặc cập nhật thành công.
- `201 Created`: tạo mới thành công.
- `204 No Content`: xóa/khôi phục thành công, không có nội dung trả về.
- `400 Bad Request` hoặc `422 Unprocessable Content`: request sai định dạng
  hoặc dữ liệu không hợp lệ.
- `401 Unauthorized`: chưa xác thực; `403 Forbidden`: không có quyền.
- `404 Not Found`: không tìm thấy giao dịch.

API thực tế cần dùng truy vấn tham số hóa và xác thực đầu vào ở phía server.
Schema BTN06 được xem không thể hiện quan hệ chủ sở hữu người dùng cho giao
dịch; nếu bổ sung nhiều tài khoản, cần thiết kế liên kết chủ sở hữu và giới hạn
truy cập theo người dùng trước khi cung cấp dữ liệu qua API.
