@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-shirt"></i> Danh sách sản phẩm</span>

        <div>
            <button type="button" class="btn btn-warning btn-sm me-1" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fa-solid fa-file-import"></i> Nhập Excel
            </button>

            <a href="{{ route('admin.sanpham.xuat') }}" class="btn btn-success btn-sm me-1">
                <i class="fa-solid fa-file-excel"></i> Xuất Excel
            </a>

            <a href="{{ route('admin.sanpham.them') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Thêm mới
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3" id="category-filter-form">
            <div class="col-md-3">
                <select name="parent_id" id="parent_id" class="form-select">
                    <option value="">-- Danh muc cấp 1 --</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="child_id" id="child_id" class="form-select">
                    <option value="">-- Danh muc cấp 2 --</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="grandchild_id" id="grandchild_id" class="form-select">
                    <option value="">-- Danh muc cấp 3 --</option>
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-outline-primary">Loc</button>
            </div>
            <div class="col-md-auto">
                <a href="{{ route('admin.sanpham') }}" class="btn btn-outline-secondary">Tat ca</a>
            </div>
        </form>

        <table class="table table-bordered table-hover table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th width="5%">#</th>
                    <th width="10%" class="text-center">Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th width="8%">Đối tượng</th>
                    <th width="10%"> Hãng SX</th>
                    <th width="15%">Danh mục</th>
                    <th width="10%" class="text-end">Đơn giá</th>
                    <th width="5%" class="text-center">Sửa</th>
                    <th width="5%" class="text-center">Xóa</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sanpham as $sp)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td class="text-center align-middle">
                        @if(!empty($sp->hinh_anh))
                            @php
                                $adminImageSrc = str_starts_with($sp->hinh_anh, 'uploads/') ? asset('public/storage/' . $sp->hinh_anh) :
                                                 (str_starts_with($sp->hinh_anh, 'img/') ? asset('public/' . $sp->hinh_anh) :
                                                 (str_starts_with($sp->hinh_anh, 'public/img/') ? asset($sp->hinh_anh) : ''));
                            @endphp
                            <img src="{{ $adminImageSrc }}" width="60" class="img-thumbnail" alt="{{ $sp->ten_san_pham }}" />
                        @else
                            <span class="badge bg-secondary">No Image</span>
                        @endif
                    </td>

                    <td class="align-middle">{{ $sp->ten_san_pham }}</td>
                    <td class="align-middle text-uppercase">{{ $sp->doi_tuong ?? 'unisex' }}</td>
                    <td class="align-middle">{{ $sp->HangSanXuat->ten_hang ?? 'N/A' }}</td>
                    <td class="align-middle">{{ $sp->DanhMuc->ten_danhmuc ?? 'N/A' }}</td>
                    <td class="text-end align-middle">{{ number_format($sp->don_gia) }} d</td>

                    <td class="text-center align-middle">
                        <a href="{{ route('admin.sanpham.sua', ['id' => $sp->id]) }}" class="btn btn-warning btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                    </td>
                    <td class="text-center align-middle">
                        <a href="{{ route('admin.sanpham.xoa', ['id' => $sp->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Ban co chac chan muon xoa san pham nay?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            {{ $sanpham->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="importModalLabel">Nhập dữ liệu từ Excel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.sanpham.nhap') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file_excel" class="form-label">Chọn tập tin Excel (.xlsx, .xls)</label>
                        <input type="file" class="form-control" id="file_excel" name="file_excel" required accept=".xlsx, .xls, .csv">
                    </div>
                    <div class="alert alert-warning small">
                        <strong>ưu ý:</strong> File Excel cần có tiêu đề cột:
                        <code>danhmuc_id</code>, <code>hangsanxuat_id</code>, <code>doi_tuong</code>, <code>ten_san_pham</code>, <code>slug</code>, <code>don_gia</code>...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ủy</button>
                    <button type="submit" class="btn btn-primary">Nhập dữ liệu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@php
    $categoryTreeData = ($danhmuc ?? collect())->map(function ($item) {
        return [
            'id' => $item->id,
            'name' => $item->ten_danhmuc,
            'parent_id' => $item->parent_id,
        ];
    })->values();
@endphp
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categories = @json($categoryTreeData);

        const selectedParentId = @json($selectedParentId ?? null);
        const selectedChildId = @json($selectedChildId ?? null);
        const selectedGrandchildId = @json($selectedGrandchildId ?? null);

        const parentSelect = document.getElementById('parent_id');
        const childSelect = document.getElementById('child_id');
        const grandchildSelect = document.getElementById('grandchild_id');

        if (!parentSelect || !childSelect || !grandchildSelect) {
            return;
        }

        const renderOptions = (select, items, placeholder, selectedValue = null) => {
            select.innerHTML = '';

            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = placeholder;
            select.appendChild(defaultOption);

            items.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = `ID ${item.id} - ${item.name}`;
                option.selected = String(selectedValue ?? '') === String(item.id);
                select.appendChild(option);
            });
        };

        const parentCategories = categories.filter((item) => item.parent_id === null);
        renderOptions(parentSelect, parentCategories, '-- Danh muc cap 1 --', selectedParentId);

        const updateChildOptions = (selectedValue = null) => {
            const children = categories.filter((item) => String(item.parent_id) === String(parentSelect.value));
            renderOptions(childSelect, children, '-- Danh muc cap 2 --', selectedValue);
            return children;
        };

        const updateGrandchildOptions = (selectedValue = null) => {
            const grandchildren = categories.filter((item) => String(item.parent_id) === String(childSelect.value));
            renderOptions(grandchildSelect, grandchildren, '-- Danh muc cap 3 --', selectedValue);
            return grandchildren;
        };

        if (selectedParentId !== null) {
            updateChildOptions(selectedChildId);
        } else {
            renderOptions(childSelect, [], '-- Danh muc cap 2 --');
        }

        if (selectedChildId !== null) {
            updateGrandchildOptions(selectedGrandchildId);
        } else {
            renderOptions(grandchildSelect, [], '-- Danh muc cap 3 --');
        }

        parentSelect.addEventListener('change', function() {
            updateChildOptions();
            renderOptions(grandchildSelect, [], '-- Danh muc cap 3 --');
        });

        childSelect.addEventListener('change', function() {
            updateGrandchildOptions();
        });
    });
</script>
@endsection
