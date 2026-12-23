@extends('layouts.admin')
@section('title', 'Kelola Pengguna')
@section('heading', 'Kelola Data Pengguna')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="small text-muted mb-0">Kelola seluruh akun admin, pemilik toko, dan pelanggan FLORISTKITA.</p>
    <button class="btn btn-rose btn-sm" data-bs-toggle="modal" data-bs-target="#newUserModal"><i class="fa-solid fa-user-plus me-1"></i>Tambah Pengguna</button>
</div>

<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau email..."></div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="pemilik" @selected(request('role') === 'pemilik')>Pemilik Toko</option>
                <option value="pelanggan" @selected(request('role') === 'pelanggan')>Pelanggan</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Filter</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Pengguna</th><th>Email</th><th>No. HP</th><th>Role</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar-circle" style="width:34px;height:34px;font-size:0.72rem">{{ $u->initials() }}</span>
                                <span class="fw-semibold">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="small">{{ $u->email }}</td>
                        <td class="small text-muted">{{ $u->phone ?: '-' }}</td>
                        <td><span class="badge-soft">{{ $u->roleLabel() }}</span></td>
                        <td><span class="fk-badge {{ $u->is_active ? 'fk-badge-success' : 'fk-badge-danger' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end text-nowrap">
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline">@csrf @method('PUT')
                                    <button class="btn btn-sm btn-outline-rose">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="d-inline" data-confirm="Hapus pengguna ini?">@csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            @else
                                <span class="small text-muted">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>

<div class="modal fade" id="newUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header border-0"><h5 class="modal-title">Tambah Pengguna Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label small fw-semibold">Nama</label><input name="name" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><label class="form-label small fw-semibold">No. HP</label><input name="phone" class="form-control"></div>
                        <div class="col-6"><label class="form-label small fw-semibold">Role</label>
                            <select name="role" id="admRole" class="form-select"><option value="pelanggan">Pelanggan</option><option value="pemilik">Pemilik Toko</option><option value="admin">Admin</option></select>
                        </div>
                    </div>
                    <div class="mb-2 adm-store-f" style="display:none"><label class="form-label small fw-semibold">Nama Toko</label><input name="store_name" class="form-control"></div>
                    <div class="mb-2 adm-store-f" style="display:none"><label class="form-label small fw-semibold">Kota Toko</label><input name="store_city" class="form-control"></div>
                    <div class="mb-2"><label class="form-label small fw-semibold">Password (min. 8 karakter)</label><input type="password" name="password" class="form-control" required></div>
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-cream" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
const ar = document.getElementById('admRole');
function syncAdmStore() {
    document.querySelectorAll('.adm-store-f').forEach(el => el.style.display = ar.value === 'pemilik' ? 'block' : 'none');
}
ar.addEventListener('change', syncAdmStore);
</script>
@endpush
@endsection
