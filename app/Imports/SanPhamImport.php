<?php

namespace App\Imports;

use App\Models\SanPham;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Hỗ trợ hàng tiêu đề

class SanPhamImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // $row là một mảng chứa dữ liệu của 1 dòng trong Excel
        // Tên key ($row['...']) phải trùng với tên cột TRONG FILE EXCEL (viết thường, không dấu, nối bằng gạch dưới)
        return new SanPham([
            'danhmuc_id'      => $row['danhmuc_id'],      // Cột Excel: danhmuc_id
            'hangsanxuat_id'  => $row['hangsanxuat_id'],  // Cột Excel: hangsanxuat_id
            'ten_san_pham'    => $row['ten_san_pham'],    // Cột Excel: ten_san_pham
            'slug'            => $row['slug'],            // Cột Excel: slug
            'don_gia'         => $row['don_gia'],         // Cột Excel: don_gia
            'mo_ta'           => $row['motasanpham'] ?? null,
            'hinh_anh'        => $row['hinh_anh'] ?? null,
        ]);
    }
}