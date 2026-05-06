@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 text-primary fw-bold">
            <i class="fa-solid fa-layer-group me-2"></i> Danh sách Chủ đề
        </h5>
        <a href="{{ route('admin.chude.them') }}" class="btn btn-success btn-sm shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Th�m m?i
        </a>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">#</th>
                        <th width="45%">Tên chủ đề</th>
                        <th width="40%">Slug (Tên không dấu)</th>
                        <th width="10%" colspan="2" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chude as $value)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            
                            <td class="fw-bold text-dark">
                                {{ $value->tenchude }}
                            </td>
                            
                            <td class="text-muted">
                                <span class="badge bg-light text-secondary border">
                                    {{ $value->tenchude_slug }}
                                </span>
                            </td>
                            
                            <td class="text-center">
                                <a href="{{ route('admin.chude.sua', ['id' => $value->id]) }}" 
                                   class="btn btn-sm btn-outline-warning" 
                                   data-bs-toggle="tooltip" 
                                   title="Sửa chủ đề">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                            
                            <td class="text-center">
                                <a href="{{ route('admin.chude.xoa', ['id' => $value->id]) }}" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa chủ đề \'{{ $value->tenchude }}\' không?')"
                                   data-bs-toggle="tooltip" 
                                   title="Xóa chủ đề">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="fa-solid fa-inbox fa-2x mb-2"></i> <br>
                                Chưa có chủ đề nào. Hãy thêm mới!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection