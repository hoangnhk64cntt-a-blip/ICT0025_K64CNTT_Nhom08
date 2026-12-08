## 1. Mục tiêu
- Hiểu AJAX và cách trao đổi dữ liệu bất đồng bộ giữa trình duyệt với máy chủ.
- Nắm được vai trò của JavaScript, PHP và JSON trong một chức năng AJAX.
- Biết cách gửi yêu cầu, xử lý phản hồi và cập nhật một phần giao diện mà không tải lại toàn bộ trang.
- Nhận biết các lưu ý về dữ liệu đầu vào, truy vấn cơ sở dữ liệu và xử lý lỗi.

## 2. Khái niệm AJAX
AJAX là viết tắt của **Asynchronous JavaScript and XML**. Đây là cách xây dựng chức năng web trong đó JavaScript gửi yêu cầu đến máy chủ và nhận kết quả ở chế độ bất đồng bộ. Khi có phản hồi, trình duyệt chỉ cập nhật phần giao diện cần thiết thay vì tải lại toàn bộ trang.
Tên gọi có chữ XML, nhưng AJAX không bắt buộc phải dùng XML. Trong ứng dụng hiện nay, dữ liệu trao đổi thường được biểu diễn bằng JSON vì gọn và thuận tiện khi xử lý bằng JavaScript.
AJAX là một kỹ thuật kết hợp các thành phần web, không phải một ngôn ngữ lập trình hay một công nghệ máy chủ riêng. JavaScript có thể dùng `fetch()` để gửi yêu cầu; PHP xử lý yêu cầu và trả dữ liệu cho trình duyệt.

## 3. Luồng hoạt động
1. Người dùng thực hiện một thao tác trên trang, chẳng hạn nhập mã sinh viên rồi rời khỏi ô nhập.
2. JavaScript lấy dữ liệu cần kiểm tra và gửi yêu cầu HTTP đến một tệp PHP.
3. PHP nhận và kiểm tra dữ liệu, sau đó thực hiện xử lý cần thiết, ví dụ truy vấn cơ sở dữ liệu.
4. PHP trả kết quả dưới dạng JSON, thường kèm tiêu đề `Content-Type: application/json; charset=utf-8`.
5. JavaScript đọc JSON và cập nhật phần tử tương ứng trên trang.
Trong suốt quá trình đó, trang hiện tại vẫn được giữ nguyên; chỉ phần giao diện liên quan được cập nhật.

## 4. Ưu điểm và hạn chế
### Ưu điểm
- Chỉ cập nhật phần nội dung cần thiết, không phải tải lại toàn bộ trang.
- Có thể giúp thao tác tương tác nhanh và liền mạch hơn.
- Phù hợp với các chức năng như kiểm tra dữ liệu, tìm kiếm gợi ý, tải thêm nội dung hoặc cập nhật trạng thái.
- JSON dễ trao đổi và xử lý ở cả phía JavaScript lẫn PHP.

### Hạn chế
- Cần viết và phối hợp xử lý ở cả phía trình duyệt lẫn máy chủ.
- Phải tính đến lỗi mạng, phản hồi lỗi và dữ liệu không đúng định dạng.
- Cập nhật giao diện bằng JavaScript đòi hỏi chú ý đến trải nghiệm người dùng và khả năng truy cập.
- AJAX không thay thế việc kiểm tra dữ liệu, phân quyền hoặc bảo vệ các chức năng phía máy chủ.

## 5. Lưu ý khi triển khai
1. Kiểm tra dữ liệu ở phía máy chủ; kiểm tra phía trình duyệt chỉ hỗ trợ trải nghiệm người dùng, không phải biện pháp bảo vệ.
2. Dùng prepared statement khi truy vấn cơ sở dữ liệu; không nối trực tiếp dữ liệu người dùng vào câu lệnh SQL.
3. Kiểm tra quyền truy cập ở endpoint PHP như với các trang khác. Không coi việc gọi bằng AJAX là một cơ chế bảo mật.
4. Trả đúng định dạng JSON và đặt tiêu đề `Content-Type` phù hợp; tránh xuất HTML, cảnh báo hoặc khoảng trắng ngoài dữ liệu JSON.
5. Dùng phương thức GET cho yêu cầu đọc dữ liệu phù hợp như ví dụ kiểm tra mã. Với dữ liệu phức tạp hoặc thao tác làm thay đổi trạng thái, cân nhắc POST và xử lý bảo vệ CSRF phù hợp.
6. Kiểm tra trạng thái phản hồi HTTP và xử lý lỗi mạng hoặc JSON không hợp lệ ở phía JavaScript.
7. Không đưa dữ liệu nhạy cảm vào phản hồi nếu giao diện không cần sử dụng.
8. `fetch()` là API hiện đại thường dùng cho các yêu cầu này; `XMLHttpRequest` hoặc thư viện như jQuery vẫn có thể gặp trong mã cũ.

## 6. Kết luận thảo luận
AJAX cho phép trang web trao đổi dữ liệu với máy chủ ở chế độ bất đồng bộ và cập nhật một phần giao diện mà không tải lại toàn bộ trang. Với một ứng dụng PHP, JavaScript có thể gửi yêu cầu bằng `fetch()`, PHP xử lý yêu cầu rồi trả JSON để trình duyệt sử dụng. Để chức năng hoạt động đáng tin cậy, cần kiểm tra dữ liệu và quyền ở phía máy chủ, trả phản hồi đúng định dạng, dùng truy vấn tham số hóa và xử lý lỗi rõ ràng.

