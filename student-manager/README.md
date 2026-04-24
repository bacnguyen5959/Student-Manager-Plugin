# Student Manager Plugin

**Version:** 1.0.0  
**Requires at least:** 5.0  
**Tested up to:** 6.4  
**Requires PHP:** 7.4  
**License:** GPLv2 or later  

## Mô tả (Description)
**Student Manager** là một plugin WordPress mạnh mẽ và trực quan, được thiết kế chuyên biệt để hỗ trợ nhà trường/giáo viên quản lý hồ sơ sinh viên dễ dàng. 

Plugin cung cấp một hệ thống quản trị dữ liệu (Backend) qua Custom Post Type và hiển thị danh sách tự động (Frontend) bằng Shortcode, tách biệt hoàn toàn với hệ thống bài viết (Post) thông thường của WordPress.

## Tính năng nổi bật (Features)

### Quản trị hệ thống (Backend)
- **Custom Post Type (Sinh viên):** Tạo một khu vực quản lý sinh viên riêng biệt trên thanh menu WordPress.
- **Hỗ trợ mặc định:** Nhập Họ tên (Title) và Tiểu sử/Ghi chú (Editor).
- **Custom Meta Boxes chuyên sâu:** 
  - `Mã số sinh viên (MSSV)`: Trường văn bản (Text).
  - `Lớp / Chuyên ngành`: Trình đơn thả xuống (Dropdown) với các ngành CNTT, Kinh tế, Marketing.
  - `Ngày sinh`: Bộ chọn ngày chuẩn (Date picker).
- **Bảo mật tuyệt đối:** Tích hợp xác thực Nonce và hàm `sanitize_text_field()` để làm sạch dữ liệu trước khi lưu vào cơ sở dữ liệu.

### Hiển thị dữ liệu (Frontend)
- **Shortcode tiện lợi:** Cung cấp shortcode `[danh_sach_sinh_vien]` để chèn vào bất kỳ Trang (Page) hoặc Bài viết (Post) nào.
- **Giao diện bảng (HTML Table):** Tự động truy vấn và hiển thị dữ liệu dưới dạng bảng chuyên nghiệp với các cột:
  - STT
  - MSSV
  - Họ và Tên
  - Lớp / Chuyên ngành
  - Ngày sinh (định dạng `dd/mm/yyyy`).
- **CSS tùy chỉnh:** Bảng được thiết kế đẹp mắt, hỗ trợ hiển thị tốt trên nhiều kích thước màn hình.

## Hướng dẫn cài đặt (Installation)
1. Tải thư mục `student-manager` chứa mã nguồn plugin.
2. Upload toàn bộ thư mục vào thư mục `/wp-content/plugins/` trên host/máy chủ localhost của bạn.
3. Truy cập vào trang quản trị WordPress (wp-admin).
4. Điều hướng tới menu **Plugins** > **Installed Plugins**.
5. Tìm plugin **Student Manager** và nhấn **Kích hoạt (Activate)**.

## Hướng dẫn sử dụng (Usage)
1. **Thêm Sinh viên mới:**
   - Truy cập menu **Sinh viên** ở thanh bên trái.
   - Nhấn **Thêm mới (Add New)**.
   - Nhập Họ tên (Tiêu đề), Tiểu sử (Nội dung) và các thông tin MSSV, Lớp, Ngày sinh ở hộp Meta Box phía dưới.
   - Nhấn **Đăng (Publish)**.
2. **Hiển thị danh sách Sinh viên:**
   - Tạo một Trang mới (Pages > Add New).
   - Đặt tiêu đề cho trang (VD: Danh sách Sinh viên).
   - Nhập shortcode `[danh_sach_sinh_vien]` vào phần nội dung trang.
   - Nhấn **Đăng (Publish)** và ra ngoài frontend để xem kết quả.
