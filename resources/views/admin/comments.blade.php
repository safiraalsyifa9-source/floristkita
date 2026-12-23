@extends('layouts.admin')
@section('title', 'Kelola Komentar')
@section('heading', 'Kelola Komentar Komunitas')
@section('content')
<form method="GET" class="card-soft p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-10"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari isi komentar..."></div>
        <div class="col-md-2 d-grid"><button class="btn btn-rose">Cari</button></div>
    </div>
</form>

<div class="card-soft p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Komentar</th><th>Penulis</th><th>Postingan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($comments as $c)
                    <tr>
                        <td class="small" style="max-width:320px">{{ $c->body }}</td>
                        <td class="small">{{ $c->user?->name ?? '-' }}</td>
                        <td class="small">
                            @if ($c->post)
                                <a href="{{ route('community.show', $c->post) }}" target="_blank">{{ \Illuminate\Support\Str::limit($c->post->title, 40) }}</a>
                            @else - @endif
                        </td>
                        <td><span class="fk-badge {{ $c->is_hidden ? 'fk-badge-danger' : 'fk-badge-success' }}">{{ $c->is_hidden ? 'Disembunyikan' : 'Tampil' }}</span></td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('admin.comments.toggle', $c) }}" class="d-inline">@csrf @method('PUT')
                                <button class="btn btn-sm btn-outline-rose">{{ $c->is_hidden ? 'Tampilkan' : 'Sembunyikan' }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.comments.destroy', $c) }}" class="d-inline" data-confirm="Hapus komentar ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada komentar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $comments->links() }}</div>
</div>
@endsection
