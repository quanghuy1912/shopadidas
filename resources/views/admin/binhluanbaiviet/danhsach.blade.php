@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-comments me-2"></i> Quản lý Bình luận
        </h5>
        {{-- Thường bình luận không cần nút thêm mới, nhưng nếu bạn muốn giữ thì để lại --}}
        {{-- <a href="{{ route('admin.binhluanbaiviet.them') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Thêm mới
        </a> --}}
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">#</th>
                        <th width="15%">Người bình luận</th>
                        <th width="50%">Nội dung & Bài viết</th>
                        <th width="10%" class="text-center">Duyệt</th>
                        <th width="10%" class="text-center">Hiển thị</th>
                        <th width="10%" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($binhluanbaiviet as $value)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-placeholder bg-secondary text-white rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        {{ substr($value->NguoiDung->name ?? 'U', 0, 1) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold text-dark">{{ $value->NguoiDung->name ?? 'Khách' }}</span>
                                        <br>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            {{ \Carbon\Carbon::parse($value->created_at)->format('d/m/Y H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="mb-1">
                                    <span class="badge bg-light text-dark border me-1">Bài viết:</span>
                                    <a href="{{ route('admin.baiviet.sua', ['id' => $value->BaiViet->id]) }}" class="fw-bold text-decoration-none text-primary">
                                        {{ Str::limit($value->BaiViet->tieude, 50) }}
                                    </a>
                                </div>
                                <div class="bg-light p-2 rounded border text-secondary fst-italic small">
                                    <i class="fa-solid fa-quote-left me-1 text-muted opacity-50"></i>
                                    {{ $value->noidungbinhluan }}
                                </div>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.binhluanbaiviet.kiemduyet', ['id' => $value->id]) }}"
                                   class="btn btn-sm {{ $value->kiemduyet == 1 ? 'btn-success' : 'btn-outline-danger' }}"
                                   data-bs-toggle="tooltip" title="Nhấn để thay đổi trạng thái">
                                    @if($value->kiemduyet == 1)
                                        <i class="fa-solid fa-check"></i> Đã duyệt
                                    @else
                                        <i class="fa-solid fa-xmark"></i> Chờ duyệt
                                    @endif
                                </a>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.binhluanbaiviet.kichhoat', ['id' => $value->id]) }}"
                                   class="btn btn-sm {{ $value->kichhoat == 1 ? 'btn-outline-primary' : 'btn-outline-secondary' }}"
                                   title="Bật/Tắt hiển thị">
                                    @if($value->kichhoat == 1)
                                        <i class="fa-solid fa-eye"></i>
                                    @else
                                        <i class="fa-solid fa-eye-slash"></i>
                                    @endif
                                </a>
                            </td>

                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.binhluanbaiviet.sua', ['id' => $value->id]) }}"
                                       class="btn btn-sm btn-warning text-white" title="Sửa">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('admin.binhluanbaiviet.xoa', ['id' => $value->id]) }}"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa bình luận này không?')"
                                       title="Xóa">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-comments fa-3x mb-3 opacity-50"></i>
                                <p class="mb-0">Chưa có bình luận nào.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
