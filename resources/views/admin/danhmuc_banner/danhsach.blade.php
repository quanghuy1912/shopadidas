@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fa-solid fa-images"></i> Banner danh muc</span>
        <a href="{{ $selectedCategoryId !== null ? route('admin.danhmuc-banner.them', ['danhmuc_id' => $selectedCategoryId]) : route('admin.danhmuc-banner.them') }}" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-plus"></i> Them banner
        </a>
    </div>
    <div class="card-body">
        <form method="get" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="danhmuc_id" class="form-select">
                    <option value="all" {{ ($selectedCategoryFilter ?? 'all') === 'all' ? 'selected' : '' }}>-- Tat ca danh muc --</option>
                    @foreach($danhmuc as $item)
                        <option value="{{ $item->id }}" {{ (int) $selectedCategoryId === (int) $item->id ? 'selected' : '' }}>
                            ID {{ $item->id }} - {{ $item->ten_danhmuc }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-outline-primary">Loc</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="5%">#</th>
                        <th width="15%">Hinh</th>
                        <th>Danh muc</th>
                        <th>Tieu de</th>
                        <th width="8%">Thu tu</th>
                        <th width="10%">Trang thai</th>
                        <th width="8%" class="text-center">Sua</th>
                        <th width="8%" class="text-center">Xoa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banner as $item)
                        <tr>
                            <td>{{ $banner->firstItem() + $loop->index }}</td>
                            <td>
                                @php
                                    $bannerListImageSrc = str_starts_with($item->hinh_anh, 'uploads/') ? asset('public/storage/' . $item->hinh_anh) :
                                                          (str_starts_with($item->hinh_anh, 'img/') ? asset('public/' . $item->hinh_anh) :
                                                          (str_starts_with($item->hinh_anh, 'public/img/') ? asset($item->hinh_anh) :
                                                          asset('public/img/banner/banner-sanpham/' . ltrim($item->hinh_anh, '/'))));
                                @endphp
                                <img src="{{ $bannerListImageSrc }}" alt="{{ $item->tieu_de ?? 'Banner danh muc' }}" class="img-thumbnail" style="width: 110px;">
                            </td>
                            <td>{{ $item->danhMuc->ten_danhmuc ?? 'N/A' }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->tieu_de ?: '-' }}</div>
                                <small class="text-muted">{{ $item->mo_ta ?: 'Khong co mo ta' }}</small>
                            </td>
                            <td>{{ $item->thu_tu }}</td>
                            <td>
                                <span class="badge {{ $item->kich_hoat ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->kich_hoat ? 'Bat' : 'Tat' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.danhmuc-banner.sua', ['id' => $item->id]) }}" class="btn btn-warning btn-sm">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.danhmuc-banner.xoa', ['id' => $item->id]) }}" class="btn btn-danger btn-sm" onclick="return confirm('Ban co chac chan muon xoa banner nay?')">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Chua co banner nao trong danh sach.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $banner->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
