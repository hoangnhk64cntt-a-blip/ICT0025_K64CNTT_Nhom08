# Báo cáo thảo luận
## 1. Mục tiêu
Tìm hiểu cách PHP nạp và thực thi nội dung từ một tệp khác bằng `include` và `require`; phân biệt hai lệnh, biết khi nào nên dùng và những lỗi cần tránh.

## 2. Khái niệm
`include` và `require` là các cấu trúc ngôn ngữ của PHP dùng để chèn nội dung của một tệp vào chương trình tại vị trí câu lệnh được gọi. Tệp được nạp có thể chứa mã PHP, HTML hoặc cả hai. Mã PHP trong tệp đó sẽ được thực thi.
```php
include 'header.php';
require 'config.php';
```
Chúng thường được dùng để chia chương trình thành các phần có thể tái sử dụng, chẳng hạn như phần đầu trang, chân trang, cấu hình hoặc các hàm dùng chung.

## 3. Điểm giống nhau
- Đều nạp và thực thi tệp được chỉ định.
- Đều giúp tránh lặp lại cùng một đoạn mã ở nhiều trang.
- Đều có thể dùng trong phạm vi hàm; các biến trong tệp được nạp chịu ảnh hưởng bởi phạm vi tại vị trí gọi lệnh.
- Đều có thể trả về giá trị: mặc định là `1` khi nạp thành công; tệp được nạp cũng có thể chủ động trả về giá trị bằng `return`.
- Đều có biến thể `_once` để tránh nạp cùng một tệp nhiều lần trong một lần chạy.

## 4. Điểm khác nhau
| Tiêu chí | `include` | `require` |
|---|---|---|
| Khi không tìm thấy hoặc không nạp được tệp | Phát cảnh báo (`E_WARNING`); chương trình thường tiếp tục chạy | Phát lỗi `Error`; chương trình dừng tại lỗi |
| Nên dùng khi | Tệp bổ sung, không thiết yếu; ví dụ một phần giao diện | Tệp bắt buộc để chương trình hoạt động; ví dụ cấu hình hoặc thư viện cốt lõi |
| Biến thể nạp một lần | `include_once` | `require_once` |

## 5. Các biến thể `_once`
`include_once` và `require_once` hoạt động tương tự các lệnh tương ứng, nhưng PHP kiểm tra để một tệp không bị nạp lại nếu tệp đó đã được nạp trước đó trong cùng quá trình thực thi. Cách này hữu ích khi nhiều tệp cùng phụ thuộc vào một tệp khai báo hàm hoặc lớp, giúp hạn chế lỗi khai báo trùng.

```php
require_once __DIR__ . '/functions.php';
```
Chỉ nên dùng `_once` khi cần bảo đảm việc nạp tệp một lần; nó không thay thế cho việc tổ chức cấu trúc chương trình hợp lý hoặc cơ chế tự động nạp lớp như Composer.

## 6. Đường dẫn tệp
- Có thể truyền đường dẫn tuyệt đối hoặc đường dẫn tương đối.
- Với đường dẫn tương đối, PHP có thể tìm trong `include_path`, thư mục của tập lệnh gọi và thư mục làm việc hiện tại.
- Để đường dẫn ổn định khi chương trình được chạy từ thư mục khác, nên kết hợp `__DIR__` với đường dẫn tương đối tính từ tệp hiện tại:

```php
require_once __DIR__ . '/includes/helpers.php';
```
`__DIR__` là thư mục chứa tệp PHP đang viết câu lệnh này.

## 7. Lưu ý khi sử dụng
1. Dùng `require` hoặc `require_once` cho thành phần thiết yếu; dùng `include` hoặc `include_once` cho thành phần có thể thiếu mà ứng dụng vẫn có cách xử lý phù hợp.
2. Dùng `__DIR__` để tránh lỗi đường dẫn do thư mục chạy chương trình thay đổi.
3. Không ghép trực tiếp dữ liệu do người dùng nhập vào đường dẫn tệp để nạp. Hãy giới hạn lựa chọn bằng danh sách cho phép; nạp đường dẫn tùy ý có thể dẫn đến việc thực thi tệp không mong muốn.
4. Không dùng `include`/`require` như cơ chế thay thế cho việc quản lý phụ thuộc hoặc tự động nạp lớp khi dự án đã có công cụ phù hợp.
5. Nếu cần kiểm tra lỗi nạp, hãy xử lý lỗi rõ ràng; không nên để ứng dụng tiếp tục trong trạng thái thiếu cấu hình hoặc chức năng cốt lõi.

## 8. Kết luận thảo luận
- Hai lệnh có cùng mục đích nạp tệp, nhưng khác nhau quan trọng ở mức độ nghiêm trọng khi tệp không nạp được. Nhóm thống nhất chọn `require_once` cho tệp bắt buộc và `include` cho các phần bổ sung như giao diện. Dùng đường dẫn dựa trên `__DIR__` giúp chương trình dễ di chuyển và đáng tin cậy hơn.

## 9. Liên hệ với bài làm

- Trong ứng dụng quản lý chi tiêu, trang `index.php` sử dụng:
```php
require_once __DIR__ . '/helpers.php';
```
- Lệnh này nạp các hàm dùng chung trong `helpers.php`, chẳng hạn `requireLogin()`, `query()` và `formatMoney()`, trước khi trang tổng quan gọi chúng. Bản thân `helpers.php` tiếp tục dùng `require_once` để nạp `config.php`, nơi khởi tạo kết nối cơ sở dữ liệu `$pdo`. Nhờ vậy, các trang có thể dùng lại phần xử lý chung thay vì viết lại, còn cấu hình kết nối được nạp đúng một lần.

- Ở đây, `require_once` phù hợp vì các tệp này thiết yếu: nếu thiếu chúng, trang không thể xác thực người dùng, truy vấn dữ liệu hoặc sử dụng các hàm cần thiết. `__DIR__` tạo đường dẫn dựa trên thư mục chứa tệp hiện tại, giúp việc nạp tệp ổn định hơn khi cách chạy chương trình thay đổi. Trong phần mã này, bài làm dùng `require_once`; không dùng `include` để nạp các thành phần trên vì chúng không phải thành phần tùy chọn.

