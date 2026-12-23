@extends('layouts.app')
@section('title', 'Komunitas Kreatif')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
    <div>
        <div class="section-eyebrow">Berbagi Inspirasi</div>
        <h2 class="section-title mb-0">Komunitas Kreatif FLORISTKITA</h2>
    </div>
    @auth
        <button class="btn btn-rose" data-bs-toggle="modal" data-bs-target="#newPostModal">
            <i class="fa-solid fa-plus me-1"></i>Buat Postingan
        </button>
    @else
        <a href="{{ route('login') }}" class="btn btn-rose"><i class="fa-solid fa-right-to-bracket me-1"></i>Masuk untuk Berbagi</a>
    @endauth
</div>

{{-- Filter Kategori & Pencarian --}}
<div class="card-soft p-3 mb-4">
    <form method="GET" class="row g-2 align-items-center mb-3">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari inspirasi, tips, tutorial..."></div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">Semua Kategori Komunitas</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }} ({{ $cat->posts_count }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="latest" @selected(request('sort') !== 'popular')>Terbaru</option>
                <option value="popular" @selected(request('sort') === 'popular')>Terpopuler</option>
            </select>
        </div>
        <div class="col-md-1 d-grid"><button class="btn btn-rose"><i class="fa-solid fa-search"></i></button></div>
    </form>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('community') }}" class="btn btn-sm {{ !request('category') ? 'btn-rose' : 'btn-cream' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('community', ['category' => $cat->id]) }}" class="btn btn-sm {{ request('category') == $cat->id ? 'btn-rose' : 'btn-cream' }}">
                <i class="fa-solid {{ $cat->icon ?: 'fa-feather' }} me-1"></i>{{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>

<div class="row g-4">
    @forelse ($posts as $post)
        <div class="col-md-6 col-lg-4">@include('partials.post-card', ['post' => $post, 'liked' => $liked])</div>
    @empty
        <div class="col-12">
            <div class="card-soft p-5 text-center text-muted">
                <i class="fa-regular fa-comments fa-2x mb-2 opacity-50"></i>
                <p class="mb-0">Belum ada postingan pada kategori ini. Jadilah yang pertama berbagi!</p>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center">{{ $posts->links() }}</div>

@auth
<div class="modal fade" id="newPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="{{ route('community.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title">Bagikan Kreasi atau Inspirasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Postingan</label>
                        <input name="title" class="form-control" value="{{ old('title') }}" placeholder="Contoh: Tips Merawat Buket Mawar Agar Awet" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Komunitas</label>
                        <select name="post_category_id" class="form-select" required>
                            <option value="">Pilih kategori...</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('post_category_id') == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Cerita / Deskripsi / Tutorial</label>
                        <textarea name="body" rows="5" class="form-control" placeholder="Bagikan ide, pengalaman, atau langkah merangkai bunga Anda..." required>{{ old('body') }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Unggah Foto (opsional, jpg/png/webp maks 2 MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/*" data-preview="#postPrev">
                        <img id="postPrev" class="d-none rounded-3 mt-2" style="max-height:180px" alt="Pratinjau">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-cream" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-rose"><i class="fa-solid fa-paper-plane me-1"></i>Publikasikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection
