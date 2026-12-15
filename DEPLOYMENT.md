# STKGears: Triển khai với Vercel và Firebase

Môi trường chính thức chạy PHP 8.4 bằng cấu hình Container của Vercel,
`Dockerfile.vercel` và FrankenPHP. Chỉ thư mục `/app/public` được dùng làm
thư mục gốc phục vụ HTTP. Firebase Authentication xử lý tài khoản dùng email
và mật khẩu. Realtime Database lưu sản phẩm, vai trò, đơn hàng và phiên PHP
dùng chung. MySQL vẫn được hỗ trợ khi chạy XAMPP trên máy cá nhân.

`vercel.json` cấu hình máy chủ tại Singapore (`sin1`) gần Realtime Database.
Yêu cầu xem danh mục công khai không tạo phiên cơ sở dữ liệu. Trang cửa hàng
lấy sản phẩm và trạng thái tài khoản đồng thời. Các API được bảo vệ tiếp tục
kiểm tra danh tính và vai trò của phiên qua cơ sở dữ liệu.

## Quy trình triển khai

1. Tạo dự án và ứng dụng web trong Firebase. Bật phương thức Email/Password
   trong Authentication. Tạo Realtime Database ở chế độ khóa, chọn khu vực gần
   ứng dụng. Không cần Firebase Hosting.
2. Chạy `php tools/configure-firebase-rules.php` để triển khai quy tắc cơ sở
   dữ liệu. Quy tắc từ chối đọc và ghi công khai, chỉ cho tài khoản dịch vụ
   của máy chủ PHP truy cập. Chỉ mục thời gian hết hạn hỗ trợ dọn phiên.
   Không bật chế độ thử nghiệm.
3. Tạo khóa tài khoản dịch vụ trong **Project settings > Service accounts**.
   Giữ kín JSON và không đưa vào commit. Đặt các biến Production trên Vercel
   gồm `DATA_BACKEND=firebase`, `FIREBASE_DATABASE_URL`,
   `FIREBASE_WEB_API_KEY`, `FIREBASE_DATA_NAMESPACE=stkgears`,
   `SESSION_LIFETIME=7200` và `FIREBASE_SERVICE_ACCOUNT_JSON`.
   Lưu biến JSON dưới dạng Sensitive.
   Có thể dùng `FIREBASE_DATABASE_SECRET` hiện có làm biến Sensitive chỉ
   dành cho máy chủ thay cho JSON. Firebase đã ngừng khuyến nghị loại khóa
   cũ này. Khi thay khóa, nên dùng OAuth với tài khoản dịch vụ.
   Không dùng lại thông tin xác thực hoặc vùng dữ liệu production cho bản xem trước.
4. Nạp các biến vào phiên terminal đáng tin cậy rồi chạy
   `php tools/seed-firebase.php`. Lệnh nhập 13 sản phẩm từ
   `firebase/catalog.json` và từ chối ghi đè danh mục đã có. Lệnh không nhập
   tài khoản, mật khẩu hoặc đơn hàng cũ. Để tạo lại danh mục từ SQL và rà soát
   trước khi nhập, chạy `php tools/build-firebase-catalog.php`.
   PHP không tự nạp tệp `.env`.
5. Kết nối repo GitHub `Pbkh042/STKGears` với Vercel, chọn nhánh `main`
   và thư mục gốc `.`. Chọn cấu hình Container và `Dockerfile.vercel`,
   bỏ cấu hình ghi đè đầu ra tĩnh nếu có. Đẩy thay đổi sau khi đã đặt đủ
   biến production.
6. Kiểm tra trang chủ, sản phẩm, đăng ký và đăng nhập bằng email, khả năng
   duy trì phiên và các chức năng đơn hàng. `/health` chỉ báo sự hiện diện
   của cấu hình, chưa xác nhận kết nối Firebase. URL trỏ đến mã nguồn riêng,
   SQL và công cụ phải trả về HTTP 404.

## Tài khoản và quản trị

Đăng ký tài khoản mới trên website bằng email và mật khẩu ít nhất 8 ký tự.
Firebase lưu mật khẩu. Ứng dụng không lưu mã băm mật khẩu trong Realtime
Database. Tên đăng nhập MySQL hiện có không tự trở thành tài khoản Firebase.
Tài khoản mới được cấp vai trò `user`.

Để cấp quyền quản trị cho chủ cửa hàng, trước tiên đăng ký và đăng nhập trên
website. Trong Firebase Console, tìm email tương ứng tại
`stkgears/users/u_ID` rồi đổi riêng trường `role` thành `admin`.
Sau đó đăng xuất và đăng nhập lại. Không cho phép ứng dụng phía người dùng
tự ghi vai trò hoặc tự cấp quyền quản trị cho tài khoản mới.

Phiên dùng chung sử dụng ID đã băm, thời hạn hết hiệu lực và cookie có thuộc
tính Secure, HttpOnly, SameSite=Lax. Token Firebase được làm mới. Khi đổi mật
khẩu, các phiên ứng dụng khác bị vô hiệu hóa. Việc thay đổi tồn kho, tạo và
hủy đơn sử dụng giao dịch ETag. Hủy đơn hoàn tồn kho một lần. Giá trong giỏ
được lấy từ máy chủ.

## Kiểm tra và bảo trì

Lệnh `php tools/test-firebase.php` chạy kiểm tra với một vùng dữ liệu riêng
và tài khoản Authentication tạm thời, sau đó xóa dữ liệu thử. Chỉ chạy khi
có thông tin xác thực máy chủ đáng tin cậy. Lệnh không sửa vùng dữ liệu
production. Không đưa khóa hoặc tệp môi trường local vào Git. Nếu khóa bị lộ,
hãy cập nhật khóa trên Vercel trước khi thu hồi khóa cũ. Theo dõi mức sử dụng
gói Spark trong Firebase Console.

Để chạy MySQL trên máy cá nhân, đặt `DATA_BACKEND=mysql` (mặc định), dùng
cấu hình cơ sở dữ liệu hiện có và chạy `php -S 127.0.0.1:8080` tại thư mục
này. Quy trình `tools/import-cloud.php` trước đây chỉ áp dụng cho MySQL.
