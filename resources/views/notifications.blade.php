@extends('layouts.panel')
@section('title', 'Notifikasi')
@section('heading', 'Notifikasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <p class="small text-muted mb-0">Pemberitahuan pesanan, pembayaran, dan aktivitas komunitas terbaru Anda.</p>
    @if (auth()->user()->unreadNotifications->count() > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">@csrf
            <button class="btn btn-outline-rose btn-sm"><i class="fa-solid fa-check-double me-1"></i>Tandai Semua Dibaca</button>
        </form>
    @endif
</div>

<div class="card-soft p-2 p-md-3">
    @forelse ($notifications as $n)
        <div class="d-flex gap-3 align-items-start p-3 rounded-3 mb-2 {{ is_null($n->read_at) ? 'border' : '' }}" style="{{ is_null($n->read_at) ? 'background:var(--soft-pink-light);border-color:var(--soft-pink)!important' : 'background:var(--white)' }}">
            <div class="stat-ico" style="width:42px;height:42px;font-size:1rem">
                <i class="fa-solid {{ $n->data['icon'] ?? 'fa-bell' }}"></i>
            </div>
            <div class="flex-fill min-w-0">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <strong style="color:var(--rose-deep)">{{ $n->data['title'] ?? 'Pemberitahuan' }}</strong>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </div>
                <p class="small text-muted mb-2">{{ $n->data['message'] ?? '' }}</p>
                <form method="POST" action="{{ route('notifications.read', $n->id) }}" class="d-inline">@csrf
                    <button class="btn btn-sm {{ is_null($n->read_at) ? 'btn-rose' : 'btn-cream' }}">
                        {{ isset($n->data['url']) ? 'Buka Detail' : 'Tandai Dibaca' }}
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="text-center text-muted py-5">
            <i class="fa-regular fa-bell-slash fa-2x mb-2 opacity-50"></i>
            <p class="mb-0">Belum ada notifikasi.</p>
        </div>
    @endforelse
    <div class="mt-3 px-2">{{ $notifications->links() }}</div>
</div>
@endsection
