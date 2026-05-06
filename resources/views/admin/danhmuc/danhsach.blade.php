@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-list"></i> Danh sach danh muc</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.danhmuc-banner') }}" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-images"></i> Banner danh muc
            </a>
            <a href="{{ route('admin.danhmuc.them') }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus"></i> Them moi
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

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
                <a href="{{ route('admin.danhmuc') }}" class="btn btn-outline-secondary">Tất cả</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center align-middle">#</th>
                        <th width="18%" class="text-center align-middle">Banner</th>
                        <th width="22%" class="align-middle">Tên danh mục</th>
                        <th width="18%" class="align-middle">Danh mục cha</th>
                        <th width="20%" class="align-middle">Slug</th>
                        <th width="5%" class="text-center align-middle">Sửa</th>
                        <th width="5%" class="text-center align-middle">Xóa</th>
                        <th width="7%" class="text-center align-middle">Quản lý</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($danhmuc as $item)
                        @php
                            $firstBanner = $item->banners->firstWhere('thu_tu', 1) ?? $item->banners->sortBy('thu_tu')->first();
                        @endphp
                        <tr>
                            <td class="text-center align-middle">{{ $loop->iteration }}</td>
                            <td class="text-center align-middle">
                                @if($firstBanner)
                                    @php
                                        $categoryBannerSrc = str_starts_with($firstBanner->hinh_anh, 'uploads/') ? asset('public/storage/' . $firstBanner->hinh_anh) :
                                                             (str_starts_with($firstBanner->hinh_anh, 'img/') ? asset('public/' . $firstBanner->hinh_anh) :
                                                             (str_starts_with($firstBanner->hinh_anh, 'public/img/') ? asset($firstBanner->hinh_anh) :
                                                             asset('public/img/banner/banner-sanpham/' . ltrim($firstBanner->hinh_anh, '/'))));
                                    @endphp
                                    <div>
                                        <img src="{{ $categoryBannerSrc }}" width="90" class="img-thumbnail" alt="{{ $item->ten_danhmuc }}">
                                        <div class="small text-muted mt-1">{{ $item->banners->count() }} banner</div>
                                    </div>
                                @else
                                    <span class="text-muted">Chưa có banner</span>
                                @endif
                            </td>
                            <td class="align-middle">{{ $item->ten_danhmuc }}</td>
                            <td class="align-middle">{{ $item->parent->ten_danhmuc ?? '-' }}</td>
                            <td class="align-middle">{{ $item->slug }}</td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.danhmuc.sua', ['id' => $item->id]) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.danhmuc.xoa', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Xoa danh muc nay? Neu danh muc van con san pham hoac danh muc con, he thong se khong cho xoa.');">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                            <td class="text-center align-middle">
                                <a href="{{ route('admin.danhmuc-banner', ['danhmuc_id' => $item->id]) }}" class="btn btn-outline-primary btn-sm text-nowrap px-3">
                                    Quản lý
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@php
    $categoryTreeData = ($allDanhMuc ?? collect())->map(function ($item) {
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
        };

        const updateGrandchildOptions = (selectedValue = null) => {
            const grandchildren = categories.filter((item) => String(item.parent_id) === String(childSelect.value));
            renderOptions(grandchildSelect, grandchildren, '-- Danh muc cap 3 --', selectedValue);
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
