@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show alert-auto rounded-4 border-0 shadow-sm mb-3">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-3">
        <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if ($errors->any())
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3">
        <div class="fw-semibold mb-1"><i class="fa-solid fa-circle-exclamation me-1"></i>Periksa kembali isian Anda:</div>
        <ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
