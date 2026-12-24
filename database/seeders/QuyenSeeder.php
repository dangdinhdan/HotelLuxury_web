<?php

namespace Database\Seeders;

use App\Models\Quyen;
use Illuminate\Database\Seeder;

class QuyenSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Hệ thống & Tổng quan
            ['ma_quyen' => 'admin.access', 'ten_quyen' => 'Truy cập khu vực quản trị', 'nhom' => 'Hệ thống', 'mo_ta' => 'Cho phép đăng nhập vào trang quản trị /admin'],
            ['ma_quyen' => 'dashboard.view', 'ten_quyen' => 'Xem bảng tổng quan KPI', 'nhom' => 'Hệ thống', 'mo_ta' => 'Xem số liệu thống kê tổng quan tại Dashboard'],

            // Tài khoản
            ['ma_quyen' => 'tai_khoan.view', 'ten_quyen' => 'Xem danh sách & hồ sơ tài khoản', 'nhom' => 'Tài khoản', 'mo_ta' => 'Xem thông tin người dùng và hội viên'],
            ['ma_quyen' => 'tai_khoan.create', 'ten_quyen' => 'Tạo tài khoản mới', 'nhom' => 'Tài khoản', 'mo_ta' => 'Tạo mới tài khoản nhân viên hoặc khách hàng từ trang quản trị'],
            ['ma_quyen' => 'tai_khoan.update', 'ten_quyen' => 'Cập nhật thông tin tài khoản', 'nhom' => 'Tài khoản', 'mo_ta' => 'Chỉnh sửa họ tên, email, SĐT, địa chỉ người dùng'],
            ['ma_quyen' => 'tai_khoan.assign_role', 'ten_quyen' => 'Phân vai trò & khóa tài khoản', 'nhom' => 'Tài khoản', 'mo_ta' => 'Gán nhiều vai trò và bật/tắt trạng thái hoạt động'],
            ['ma_quyen' => 'tai_khoan.delete', 'ten_quyen' => 'Xóa mềm tài khoản', 'nhom' => 'Tài khoản', 'mo_ta' => 'Đưa tài khoản vào danh sách lưu trữ'],

            // Vai trò & Phân quyền
            ['ma_quyen' => 'vai_tro.view', 'ten_quyen' => 'Xem vai trò & ma trận quyền', 'nhom' => 'Vai trò & Phân quyền', 'mo_ta' => 'Xem danh sách vai trò và các quyền đang gán'],
            ['ma_quyen' => 'vai_tro.create', 'ten_quyen' => 'Tạo vai trò mới', 'nhom' => 'Vai trò & Phân quyền', 'mo_ta' => 'Thêm chức vụ mới và gán quyền hạn'],
            ['ma_quyen' => 'vai_tro.update', 'ten_quyen' => 'Cập nhật vai trò & quyền hạn', 'nhom' => 'Vai trò & Phân quyền', 'mo_ta' => 'Chỉnh sửa tên vai trò và danh sách quyền'],
            ['ma_quyen' => 'vai_tro.delete', 'ten_quyen' => 'Xóa vai trò tùy chỉnh', 'nhom' => 'Vai trò & Phân quyền', 'mo_ta' => 'Xóa các vai trò không phải mặc định'],

            // Loại phòng
            ['ma_quyen' => 'loai_phong.view', 'ten_quyen' => 'Xem danh sách loại phòng', 'nhom' => 'Loại phòng', 'mo_ta' => 'Xem hạng phòng, đơn giá niêm yết và sức chứa'],
            ['ma_quyen' => 'loai_phong.create', 'ten_quyen' => 'Thêm loại phòng mới', 'nhom' => 'Loại phòng', 'mo_ta' => 'Tạo hạng phòng mới trong hệ thống'],
            ['ma_quyen' => 'loai_phong.update', 'ten_quyen' => 'Cập nhật loại phòng', 'nhom' => 'Loại phòng', 'mo_ta' => 'Chỉnh sửa tên, giá mặc định, sức chứa, mô tả'],
            ['ma_quyen' => 'loai_phong.delete', 'ten_quyen' => 'Xóa loại phòng', 'nhom' => 'Loại phòng', 'mo_ta' => 'Xóa mềm hạng phòng'],

            // Buồng phòng
            ['ma_quyen' => 'phong.view', 'ten_quyen' => 'Xem sơ đồ & chi tiết phòng', 'nhom' => 'Buồng phòng', 'mo_ta' => 'Xem danh sách phòng theo tầng và trạng thái'],
            ['ma_quyen' => 'phong.create', 'ten_quyen' => 'Thêm buồng phòng mới', 'nhom' => 'Buồng phòng', 'mo_ta' => 'Tạo phòng mới và tải ảnh phòng'],
            ['ma_quyen' => 'phong.update', 'ten_quyen' => 'Cập nhật thông tin buồng phòng', 'nhom' => 'Buồng phòng', 'mo_ta' => 'Chỉnh sửa số phòng, tầng, giá, hình ảnh'],
            ['ma_quyen' => 'phong.update_status', 'ten_quyen' => 'Cập nhật trạng thái phòng', 'nhom' => 'Buồng phòng', 'mo_ta' => 'Chuyển trạng thái Trống / Đang ở / Đang dọn / Bảo trì'],
            ['ma_quyen' => 'phong.delete', 'ten_quyen' => 'Xóa buồng phòng', 'nhom' => 'Buồng phòng', 'mo_ta' => 'Xóa mềm buồng phòng'],

            // Đặt phòng (Giai đoạn 4)
            ['ma_quyen' => 'dat_phong.view', 'ten_quyen' => 'Xem danh sách đặt phòng', 'nhom' => 'Đặt phòng', 'mo_ta' => 'Tra cứu đơn đặt phòng và lịch nhận/trả phòng'],
            ['ma_quyen' => 'dat_phong.create', 'ten_quyen' => 'Tạo đơn đặt phòng tại quầy', 'nhom' => 'Đặt phòng', 'mo_ta' => 'Đặt phòng trực tiếp cho khách vãng lai'],
            ['ma_quyen' => 'dat_phong.checkin', 'ten_quyen' => 'Xác nhận Check-in', 'nhom' => 'Đặt phòng', 'mo_ta' => 'Làm thủ tục nhận phòng cho khách'],
            ['ma_quyen' => 'dat_phong.checkout', 'ten_quyen' => 'Xác nhận Check-out', 'nhom' => 'Đặt phòng', 'mo_ta' => 'Làm thủ tục trả phòng và quyết toán'],
            ['ma_quyen' => 'dat_phong.cancel', 'ten_quyen' => 'Hủy đơn đặt phòng', 'nhom' => 'Đặt phòng', 'mo_ta' => 'Hủy đơn đặt phòng và ghi nhận lý do'],

            // Thanh toán & Hóa đơn (Giai đoạn 5)
            ['ma_quyen' => 'giao_dich.view', 'ten_quyen' => 'Xem giao dịch & đối soát SePay', 'nhom' => 'Thanh toán & Hóa đơn', 'mo_ta' => 'Kiểm tra lịch sử thanh toán QR và log webhook'],
            ['ma_quyen' => 'giao_dich.confirm', 'ten_quyen' => 'Xác nhận thanh toán thủ công', 'nhom' => 'Thanh toán & Hóa đơn', 'mo_ta' => 'Duyệt giao dịch tiền mặt hoặc chuyển khoản tại quầy'],
            ['ma_quyen' => 'hoa_don.view', 'ten_quyen' => 'Xem & xuất hóa đơn', 'nhom' => 'Thanh toán & Hóa đơn', 'mo_ta' => 'Xem chi tiết và in hóa đơn thanh toán'],

            // Đánh giá & Báo cáo (Giai đoạn 6)
            ['ma_quyen' => 'danh_gia.view', 'ten_quyen' => 'Xem đánh giá khách hàng', 'nhom' => 'Đánh giá & Báo cáo', 'mo_ta' => 'Xem phản hồi và điểm đánh giá phòng'],
            ['ma_quyen' => 'danh_gia.moderate', 'ten_quyen' => 'Duyệt / Ẩn đánh giá', 'nhom' => 'Đánh giá & Báo cáo', 'mo_ta' => 'Kiểm duyệt nội dung đánh giá của khách hàng'],
            ['ma_quyen' => 'bao_cao.view', 'ten_quyen' => 'Xem báo cáo doanh thu', 'nhom' => 'Đánh giá & Báo cáo', 'mo_ta' => 'Xem thống kê doanh thu và công suất buồng phòng'],
        ];

        foreach ($permissions as $item) {
            Quyen::updateOrCreate(['ma_quyen' => $item['ma_quyen']], $item);
        }
    }
}
