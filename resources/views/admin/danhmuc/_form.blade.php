<div class="mb-3">
    <label class="form-label">Ten danh muc <span class="text-danger">*</span></label>
    <input
        type="text"
        class="form-control @error('ten_danhmuc') is-invalid @enderror"
        name="ten_danhmuc"
        value="{{ old('ten_danhmuc', $danhmuc->ten_danhmuc ?? '') }}"
        required
    />
    @error('ten_danhmuc')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Danh mục cha</label>
    <select class="form-select @error('parent_id') is-invalid @enderror" name="parent_id">
        <option value="">-- Khong co --</option>
        @foreach($danhmucCha ?? [] as $item)
            <option value="{{ $item->id }}" {{ (string) old('parent_id', $danhmuc->parent_id ?? '') === (string) $item->id ? 'selected' : '' }}>
                ID {{ $item->id }} - {{ $item->ten_danhmuc }}
            </option>
        @endforeach
    </select>
    @error('parent_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Ảnh Banner (nếu có)</label>
    <input
        type="file"
        class="form-control @error('banner_anh') is-invalid @enderror"
        name="banner_anh"
        accept="image/*"
    />
    @error('banner_anh')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(!empty($danhmuc->banner_anh ?? null))
        <div class="mt-2">
            <img src="{{ asset('public/storage/' . $danhmuc->banner_anh) }}" alt="{{ $danhmuc->ten_danhmuc ?? 'Banner danh muc' }}" class="img-thumbnail" style="max-height: 120px;">
        </div>
    @endif
</div>

@if(!empty($danhmuc->id ?? null))
    <div class="alert alert-info mb-0">
        Banner danh muc da duoc tach sang bang rieng.
        <a href="{{ route('admin.danhmuc-banner', ['danhmuc_id' => $danhmuc->id]) }}" class="alert-link">Mở danh sách banner của danh mục này</a>.
    </div>
@endif
