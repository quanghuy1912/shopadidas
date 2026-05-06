@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-newspaper me-2"></i> Danh sách bài viết
        </h5>
        <a href="{{ route('admin.baiviet.them') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Thêm mới
        </a>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">#</th>
                        <th width="15%">Chủ đề</th>
                        <th width="50%">Thông tin bài viết</th>
                        <th width="10%" class="text-center">Kiểm duyệt</th>
                        <th width="10%" class="text-center">Hiển thị</th>
                        <th width="10%" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($baiviet as $value)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            
                            <td>
                                <span class="badge bg-info text-dark">{{ $value->ChuDe->tenchude ?? 'Không có chủ đề' }}</span>
                            </td>
                            
                            <td>
                                <a href="{{ route('admin.baiviet.sua', ['id' => $value->id]) }}" class="fw-bold text-decoration-none text-dark d-block mb-1" style="font-size: 1.1rem;">
                                    {{ $value->tieude }}
                                </a>
                                
                                <div class="small text-muted">
                                    <span class="me-3">
                                        <i class="fa-solid fa-user me-1 text-secondary"></i> {{ $value->NguoiDung->name ?? '?n danh' }}
                                    </span>
                                    <span class="me-3">
                                        <i class="fa-solid fa-calendar-days me-1 text-secondary"></i> 
                                        {{ \Carbon\Carbon::parse($value->created_at)->format('d/m/Y H:i') }}
                                    </span>
                                    <span>
                                        <i class="fa-solid fa-eye me-1 text-secondary"></i> {{ number_format($value->luotxem) }}
                                    </span>
                                </div>
                            </td>
                            
                            <td class="text-center">
                                <a href="{{ route('admin.baiviet.kiemduyet', ['id' => $value->id]) }}" 
                                   class="btn btn-sm {{ $value->kiemduyet == 1 ? 'btn-outline-success' : 'btn-outline-danger' }}"
                                   data-bs-toggle="tooltip" title="Nh?n d? thay d?i">
                                    @if($value->kiemduyet == 1)
                                        <i class="fa-solid fa-check-circle"></i> Đã duyệt
                                    @else
                                        <i class="fa-solid fa-circle-xmark"></i> Chưa duyệt
                                    @endif
                                </a>
                            </td>
                            
                            <td class="text-center">
                                <a href="{{ route('admin.baiviet.kichhoat', ['id' => $value->id]) }}" 
                                   class="btn btn-sm {{ $value->kichhoat == 1 ? 'btn-outline-primary' : 'btn-outline-secondary' }}"
                                   data-bs-toggle="tooltip" title="Nh?n d? thay đổi">
                                    @if($value->kichhoat == 1)
                                        <i class="fa-solid fa-eye"></i> Hi?n
                                    @else
                                        <i class="fa-solid fa-eye-slash"></i> ?n
                                    @endif
                                </a>
                            </td>
                            
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.baiviet.sua', ['id' => $value->id]) }}" 
                                       class="btn btn-sm btn-warning text-white" 
                                       title="S?a">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="{{ route('admin.baiviet.xoa', ['id' => $value->id]) }}" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Bạn có chắc chắn xóa bài viết \'{{ $value->tieude }}\' không?')"
                                       title="Xóa">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-file-circle-xmark fa-3x mb-3"></i>
                                <p>Chưa có bài viết nào.</p>
                                <a href="{{ route('admin.baiviet.them') }}" class="btn btn-primary btn-sm">Viết bài mới ngay</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- <div class="card-footer bg-white">
            {{ $baiviet->links('pagination::bootstrap-5') }}
        </div> --}}
    </div>
</div>

<style>
    .btn-group .btn {
        border-radius: 0;
    }
    .btn-group .btn:first-child {
        border-top-left-radius: 0.25rem;
        border-bottom-left-radius: 0.25rem;
    }
    .btn-group .btn:last-child {
        border-top-right-radius: 0.25rem;
        border-bottom-right-radius: 0.25rem;
    }
</style>
@endsection