<div class="mb-3">
    <label class="form-label">Danh muc <span class="text-danger">*</span></label>
    <select class="form-select @error('danhmuc_id') is-invalid @enderror" name="danhmuc_id" required>
        <option value="">-- Chon danh muc --</option>
        @foreach($danhmuc as $item)
            <option value="{{ $item->id }}" {{ (int) old('danhmuc_id', $banner->danhmuc_id ?? $selectedCategoryId ?? 0) === (int) $item->id ? 'selected' : '' }}>
                ID {{ $item->id }} - {{ $item->ten_danhmuc }}
            </option>
        @endforeach
    </select>
    @error('danhmuc_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tiêu đề</label>
    <input type="text" class="form-control @error('tieu_de') is-invalid @enderror" name="tieu_de" value="{{ old('tieu_de', $banner->tieu_de ?? '') }}">
    @error('tieu_de')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Mô tả ngắn</label>
    <input type="text" class="form-control @error('mo_ta') is-invalid @enderror" name="mo_ta" value="{{ old('mo_ta', $banner->mo_ta ?? '') }}">
    @error('mo_ta')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Link chuyển hướng</label>
    <input type="text" class="form-control @error('link') is-invalid @enderror" name="link" value="{{ old('link', $banner->link ?? '') }}" placeholder="https://... hoac /san-pham/...">
    @error('link')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Thứ tự</label>
        <input type="number" min="0" class="form-control @error('thu_tu') is-invalid @enderror" name="thu_tu" value="{{ old('thu_tu', $banner->thu_tu ?? 0) }}">
        @error('thu_tu')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label d-block">Trạng thái</label>
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" role="switch" id="kich_hoat" name="kich_hoat" value="1" {{ old('kich_hoat', $banner->kich_hoat ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="kich_hoat">Hiển thị banner</label>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Hình banner {{ isset($banner) ? '' : '*' }}</label>
    <input type="file" class="form-control @error('hinh_anh') is-invalid @enderror" name="hinh_anh" accept="image/*" {{ isset($banner) ? '' : 'required' }}>
    @error('hinh_anh')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if(!empty($banner->hinh_anh ?? null))
    <div class="mb-3">
        <label class="form-label d-block">Hình hiện tại</label>
        @php
            $currentBannerSrc = str_starts_with($banner->hinh_anh, 'uploads/') ? asset('public/storage/' . $banner->hinh_anh) :
                                (str_starts_with($banner->hinh_anh, 'img/') ? asset('public/' . $banner->hinh_anh) :
                                (str_starts_with($banner->hinh_anh, 'public/img/') ? asset($banner->hinh_anh) :
                                asset('public/img/banner/banner-sanpham/' . ltrim($banner->hinh_anh, '/'))));
        @endphp
        <img src="{{ $currentBannerSrc }}" alt="{{ $banner->tieu_de ?? 'Banner danh muc' }}" class="img-thumbnail" style="max-width: 240px;">
    </div>
@endif
