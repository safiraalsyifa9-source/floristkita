@extends('layouts.admin')
@section('title', 'Kelola Komunitas')
@section('heading', 'Kelola Komunitas & Laporan Konten')
@section('content')
<div class="card-soft p-3 p-md-4 mb-4">
    <h5 class="mb-3"><i class="fa-solid fa-flag text-danger me-2"></i>Laporan Konten dari Pengguna</h5>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Postingan</th><th>Pelapor</th><th>Alasan</th><th>Status</th><th class="text-end">Tindakan Admin</th></tr></thead>
            <tbody>
                @forelse ($reports as $rep)
                    <tr>
                        <td>
                            @if ($rep->post)
                                <a href="{{ route('community.show', $rep->post) }}" target="_blank" class="fw-semibold text-decoration-none">{{ $rep->post->title }}</a>
                                <div class="small text-muted">oleh {{ $rep->post->user?->name }}</div>
                            @else
                                <span class="text-muted">Postingan sudah dihapus</span>
                            @endif
                        </td>
                        <td class="small">{{ $rep->user?->name ?? '-' }}</td>
                        <td class="small">
                            <strong>{{ $rep->reason }}</strong>
                            @if ($rep->description)<div class="text-muted">{{ $rep->description }}</div>@endif
                        </td>
                        <td><span class="fk-badge {{ badge_class($rep->status) }}">{{ ucfirst($rep->status) }}</span></td>
                        <td class="text-end">
                            @if ($rep->status === 'pending')
                                <div class="d-flex gap-1 justify-content-end flex-wrap">
                                    <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}">@csrf
                                        <input type="hidden" name="action" value="hide_post">
                                        <button class="btn btn-sm btn-warning">Sembunyikan</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}" data-confirm="Hapus postingan ini?">@csrf
                                        <input type="hidden" name="action" value="delete_post">
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.reports.resolve', $rep) }}">@csrf
                                        <input type="hidden" name="action" value="dismiss">
                                        <button class="btn btn-sm btn-cream">Abaikan</button>
                                    </form>
                                </div>
                            @else
                                <small class="text-muted">Ditinjau {{ $rep->reviewed_at?->diffForHumans() }}</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada laporan konten.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card-soft p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="mb-0">Seluruh Postingan Komunitas</h5>
        <form method="GET" class="d-flex gap-2">
            <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul...">
            <select name="status" class="form-select form-select-sm" style="width:140px">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
            </select>
            <button class="btn btn-sm btn-rose">Filter</button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Suka</th><th>Komentar</th><th>Laporan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($posts as $p)
                    <tr>
                        <td><a href="{{ route('community.show', $p) }}" target="_blank" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $p->title }}</a></td>
                        <td class="small">{{ $p->user?->name ?? '-' }}</td>
                        <td><span class="badge-soft">{{ $p->category?->name ?? ucfirst($p->type) }}</span></td>
                        <td>{{ $p->likes_count }}</td>
                        <td>{{ $p->comments_count }}</td>
                        <td>@if ($p->reports_count > 0)<span class="fk-badge fk-badge-danger">{{ $p->reports_count }}</span>@else 0 @endif</td>
                        <td><span class="fk-badge {{ badge_class($p->status) }}">{{ ucfirst($p->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.posts.toggle', $p) }}" class="d-inline">@csrf @method('PUT')
                                <button class="btn btn-sm btn-outline-rose">{{ $p->status === 'published' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('community.destroy', $p) }}" class="d-inline" data-confirm="Hapus postingan ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada postingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $posts->links() }}</div>
</div>
@endsection
