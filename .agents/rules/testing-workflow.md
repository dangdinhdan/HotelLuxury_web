---
trigger: always_on
description: Quy tắc bắt buộc về viết và chạy kiểm thử (Unit/Feature Test) trước khi hoàn thành bất kỳ chức năng nào.
---

# Quy Tắc Hoàn Thiện Chức Năng & Kiểm Thử

Khi xây dựng tính năng mới hoặc chỉnh sửa logic nghiệp vụ trong dự án này, **bắt buộc** thực hiện đủ vòng lặp sau trước khi báo hoàn thành cho người dùng:

1. **Hoàn thiện code chức năng** theo đúng kiến trúc dự án (`Controller` → `Request` → `Service` → `Model` / `Blade`).
2. **Viết hoặc cập nhật Unit Test / Feature Test**:
   - Bổ sung test trong `tests/Unit/` (cho Service/Model) và `tests/Feature/` (cho Route/Controller/Validation/RBAC) bao phủ cả luồng thành công lẫn các trường hợp biên/lỗi chính.
3. **Chạy kiểm thử rõ ràng**:
   - Chạy test liên quan (và bộ test bị ảnh hưởng) bằng PHPUnit / `php artisan test` (hoặc `vendor/bin/phpunit`).
   - Báo cáo rõ lệnh đã chạy và kết quả pass (số test / assertions).
4. **Vòng lặp Sửa → Test lại**:
   - Nếu bất kỳ test nào fail hoặc gặp lỗi môi trường chạy test, **không được bỏ qua hay báo xong**.
   - Phải phân tích nguyên nhân, sửa code/test rồi chạy lại cho đến khi toàn bộ test liên quan đều **PASS 100%**.
5. **Chỉ kết luận hoàn thành** sau khi kiểm thử đã chạy xanh rõ ràng.
