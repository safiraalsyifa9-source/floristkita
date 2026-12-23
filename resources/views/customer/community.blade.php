@extends('layouts.customer')
@section('title', 'Komunitas Saya')
@section('heading', 'Komunitas Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="small text-muted mb-0">Kelola postingan kreasi bunga Anda dan lihat inspirasi yang Anda sukai.</p>
    <div class="d-flex gap-2">
        <a href="{{ route('community') }}" class="btn btn-cream btn-sm">Jelajahi Komunitas</a>
        <button class="btn btn-rose btn-sm" data-bs-toggle="modal" data-bs-target="#custNewPost"><i class="fa-solid fa-plus me-1"></i>Postingan Baru</button>
    </div>
</div>

<div class="card-soft p-3 p-md-4 mb-4">
    <h5 class="mb-3">Postingan Saya ({{ $myPosts->total() }})</h5>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Postingan</th><th>Kategori</th><th>Suka</th><th>Komentar</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($myPosts as $post)
                    <tr>
                        <td><a href="{{ route('community.show', $post) }}" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $post->title }}</a></td>
                        <td><span class="badge-soft">{{ $post->category->name ?? '-' }}</span></td>
                        <td>{{ $post->likes_count }}</td>
                        <td>{{ $post->visible_comments_count }}</td>
                        <td><span class="fk-badge {{ badge_class($post->status) }}">{{ ucfirst($post->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('community.edit', $post) }}" class="btn btn-sm btn-outline-rose"><i class="fa-solid fa-pen"></i></a>
                            <form method="POST" action="{{ route('community.destroy', $post) }}" class="d-inline" data-confirm="Hapus postingan ini?">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Anda belum membuat postingan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $myPosts->links() }}</div>
</div>

@if ($likedPosts->count())
    <h5 class="mb-3">Postingan yang Anda Sukai</h5>
    <div class="row g-3">
        @foreach ($likedPosts as $post)
            <div class="col-md-6 col-lg-4">@include('partials.post-card', ['post' => $post, 'liked' => $likedPosts->pluck('id')->all()])</div>
        @endforeach
    </div>
@endif

<div class="modal fade" id="custNewPost" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="{{ route('community.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0"><h5 class="modal-title">Buat Postingan Baru</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label small fw-semibold">Judul</label><input name="title" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Kategori</label><select name="post_category_id" class="form-select" required>@foreach ($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Isi Postingan</label><textarea name="body" rows="4" class="form-control" required></textarea></div>
                    <div class="mb-2"><label class="form-label small fw-semibold">Foto (opsional)</label><input type="file" name="image" class="form-control" accept="image/*"></div>
                </div>
                <div class="modal-footer border-0"><button type="button" class="btn btn-cream" data-bs-dismiss="modal">Batal</button><button class="btn btn-rose">Publikasikan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
