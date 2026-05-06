CREATE TABLE IF NOT EXISTS trang_thai_don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_trang_thai VARCHAR(50) NOT NULL,
    ma VARCHAR(50) NOT NULL UNIQUE,
    mo_ta VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO trang_thai_don_hang (ten_trang_thai, ma, mo_ta) VALUES
('Chờ xác nhận', 'pending', 'Đơn hàng mới tạo, chờ admin xác nhận'),
('Đã xác nhận', 'confirmed', 'Đơn hàng đã được xác nhận'),
('Đang giao', 'shipping', 'Đơn hàng đang được vận chuyển'),
('Hoàn thành', 'completed', 'Đơn hàng đã giao thành công'),
('Đã hủy', 'cancelled', 'Đơn hàng bị hủy');
