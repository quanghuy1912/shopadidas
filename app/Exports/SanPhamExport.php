<?php

namespace App\Exports;

use App\Models\SanPham;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SanPhamExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return SanPham::all();
    }

    // Định nghĩa tiêu đề cột trong file Excel
    public function headings(): array
    {
        return [
            'Mã SP',
            'Tên sản phẩm',
            'Slug',
            'Đơn giá',
            'Danh mục ID',
            'Hãng SX ID',
            'Hình ảnh',
            'Ngày tạo',
        ];
    }

    // Map dữ liệu từ CSDL sang từng cột Excel
    public function map($sanpham): array
    {
        return [
            $sanpham->id,
            $sanpham->ten_san_pham,
            $sanpham->slug,
            $sanpham->don_gia,
            $sanpham->danhmuc_id,
            $sanpham->hangsanxuat_id,
            $sanpham->hinh_anh,
            $sanpham->created_at,
        ];
    }
}