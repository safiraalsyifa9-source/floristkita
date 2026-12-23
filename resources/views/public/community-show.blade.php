@extends('layouts.app')
@section('title', $post->title)
@section('content')
<nav aria-label="breadcrumb" class="small mb-3">
    <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('community') }}">Komunitas</a></li>
        <li class="breadcrumb-item active">{{ \Illuminate\Support\Str::limit($post->title, 40) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="card-soft p-3 p-md-4 mb-4">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('author.show', $post->user) }}" class="text-decoration-none">
                        <span class="avatar-circle">{{ $post->user->initials() }}</span>
                    </a>
                    <div class="lh-sm">
                        <a href="{{ route('author.show', $post->user) }}" class="fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $post->user->name }}</a>
                        <div class="small text-muted">{{ $post->user->roleLabel() }} · {{ $post->created_at->format('d M Y') }} · {{ $post->views_count }} tayangan</div>
                    </div>
                </div>
                <span class="badge-soft">{{ $post->category->name ?? ucfirst($post->type) }}</span>
            </div>

            <h1 class="h2 mb-3">{{ $post->title }}</h1>

            @if ($post->image_url)
                <img src="{{ $post->image_url }}" class="post-detail-img mb-4" alt="{{ $post->title }}">
            @endif

            <div class="mb-4" style="white-space:pre-line;line-height:1.78">{{ $post->body }}</div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top" style="border-color:var(--border-soft)!important">
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <form method="POST" action="{{ route('community.like', $post) }}" class="js-like-form">
                            @csrf
                            <button class="btn btn-sm {{ $isLiked ? 'btn-rose' : 'btn-outline-rose' }}" type="submit">
                                <i class="{{ $isLiked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                                <span class="js-like-count ms-1">{{ $post->likes_count }}</span> Suka
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-rose"><i class="fa-regular fa-heart me-1"></i>{{ $post->likes_count }} Suka</a>
                    @endauth
                    <span class="small text-muted ms-2"><i class="fa-regular fa-comment me-1"></i>{{ $post->visible_comments_count }} Komentar</span>
                </div>

                @auth
                    <div class="d-flex gap-2">
                        @if (auth()->id() === $post->user_id || auth()->user()->isAdmin())
                            <a href="{{ route('community.edit', $post) }}" class="btn btn-sm btn-cream"><i class="fa-solid fa-pen me-1"></i>Edit</a>
                            <form method="POST" action="{{ route('community.destroy', $post) }}" data-confirm="Hapus postingan ini?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash me-1"></i>Hapus</button>
                            </form>
                        @endif
                        @if (auth()->id() !== $post->user_id)
                            <button class="btn btn-sm btn-cream text-danger" data-bs-toggle="modal" data-bs-target="#reportModal" {{ $alreadyReported ? 'disabled' : '' }}>
                                <i class="fa-regular fa-flag me-1"></i>{{ $alreadyReported ? 'Sudah Dilaporkan' : 'Laporkan' }}
                            </button>
                        @endif
                    </div>
                @endauth
            </div>
        </article>

        {{-- Komentar --}}
        <div class="card-soft p-3 p-md-4">
            <h5 class="mb-3">Komentar ({{ $post->visibleComments->count() }})</h5>
            @auth
                <form method="POST" action="{{ route('community.comment', $post) }}" class="mb-4">
                    @csrf
                    <div class="input-group">
                        <input name="body" class="form-control" placeholder="Tulis komentar hangat atau pertanyaan Anda..." required maxlength="1000">
                        <button class="btn btn-rose"><i class="fa-solid fa-paper-plane me-1"></i>Kirim</button>
                    </div>
                </form>
            @else
                <div class="p-3 rounded-3 mb-4 small text-center" style="background:var(--cream)">
                    <a href="{{ route('login') }}" class="fw-semibold">Login</a> untuk ikut berkomentar pada postingan ini.
                </div>
            @endauth

            @forelse ($post->visibleComments->sortByDesc('created_at') as $c)
                <div class="d-flex gap-2 p-3 rounded-3 mb-2" style="background:var(--cream);border:1px solid var(--border-soft)">
                    <span class="avatar-circle" style="width:34px;height:34px;font-size:0.72rem">{{ $c->user?->initials() ?? 'U' }}</span>
                    <div class="flex-fill min-w-0">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <a href="{{ route('author.show', $c->user) }}" class="small fw-semibold text-decoration-none" style="color:var(--rose-deep)">{{ $c->user?->name ?? 'Pengguna' }}</a>
                            <div class="d-flex align-items-center gap-2">
                                <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
                                @auth
                                    @if (auth()->id() === $c->user_id || auth()->id() === $post->user_id || auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('community.comment.destroy', $c) }}" data-confirm="Hapus komentar ini?">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-link btn-sm text-danger p-0" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                        <p class="small mb-0 mt-1">{{ $c->body }}</p>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada komentar. Mulai diskusi sekarang!</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-soft p-4 text-center mb-4">
            <span class="avatar-circle avatar-lg mx-auto mb-2">{{ $post->user->initials() }}</span>
            <h5 class="mb-0">{{ $post->user->name }}</h5>
            <span class="badge-soft my-2 d-inline-block">{{ $post->user->roleLabel() }}</span>
            <p class="small text-muted mb-3">{{ $post->user->bio ?: 'Anggota aktif komunitas kreatif FLORISTKITA.' }}</p>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('author.show', $post->user) }}" class="btn btn-outline-rose btn-sm">Profil Penulis</a>
                @if ($post->user->store)
                    <a href="{{ route('stores.show', $post->user->store) }}" class="btn btn-rose btn-sm">Kunjungi Toko</a>
                @endif
            </div>
        </div>

        @if ($related->count())
            <div class="card-soft p-3">
                <h6 class="mb-3">Inspirasi Terkait</h6>
                @foreach ($related as $rp)
                    <a href="{{ route('community.show', $rp) }}" class="d-flex gap-2 align-items-center text-decoration-none mb-2 p-2 rounded-3" style="background:var(--cream)">
                        @if ($rp->image_url)
                            <img src="{{ $rp->image_url }}" width="56" height="56" class="rounded-3" style="object-fit:cover" alt="">
                        @endif
                        <div class="min-w-0">
                            <div class="small fw-semibold text-truncate" style="color:var(--rose-deep)">{{ $rp->title }}</div>
                            <div class="text-muted" style="font-size:0.72rem"><i class="fa-regular fa-heart me-1"></i>{{ $rp->likes_count }} · <i class="fa-regular fa-comment me-1"></i>{{ $rp->visible_comments_count }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

@auth
<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="{{ route('community.report', $post) }}">
                @csrf
                <div class="modal-header border-0">
                    <h5 class="modal-title">Laporkan Postingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Pelaporan</label>
                        <select name="reason" class="form-select" required>
                            <option value="Spam atau Promosi Berlebihan">Spam atau Promosi Berlebihan</option>
                            <option value="Konten Tidak Pantas">Konten Tidak Pantas</option>
                            <option value="Informasi Menyesatkan">Informasi Menyesatkan</option>
                            <option value="Pelanggaran Hak Cipta">Pelanggaran Hak Cipta</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Keterangan Tambahan (opsional)</label>
                        <textarea name="description" rows="3" class="form-control" maxlength="500" placeholder="Jelaskan singkat mengapa postingan ini perlu ditinjau admin..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-cream" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger rounded-pill px-4">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection
