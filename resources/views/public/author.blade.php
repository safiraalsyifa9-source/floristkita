@extends('layouts.app')
@section('title', 'Profil ' . $user->name)
@section('content')
<div class="card-soft p-4 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 justify-content-between">
        <div class="d-flex align-items-center gap-3">
            @if ($user->avatar_url)
                <img src="{{ $user->avatar_url }}" class="avatar-circle avatar-lg" alt="{{ $user->name }}">
            @else
                <div class="avatar-circle avatar-lg">{{ $user->initials() }}</div>
            @endif
            <div>
                <h2 class="h3 mb-1">{{ $user->name }}</h2>
                <span class="badge-soft">{{ $user->roleLabel() }}</span>
                <div class="small text-muted mt-1">Bergabung {{ $user->created_at->translatedFormat('F Y') }} · {{ $posts->total() }} postingan</div>
                @if ($user->bio)<p class="small mb-0 mt-2">{{ $user->bio }}</p>@endif
            </div>
        </div>
        @if ($user->store)
            <a href="{{ route('stores.show', $user->store) }}" class="btn btn-rose align-self-start align-self-md-center">
                <i class="fa-solid fa-store me-1"></i>Kunjungi {{ $user->store->name }}
            </a>
        @endif
    </div>
</div>

<h4 class="section-title mb-3">Kreasi &amp; Postingan {{ $user->name }}</h4>
<div class="row g-3 g-md-4">
    @forelse ($posts as $post)
        <div class="col-md-6 col-lg-4">@include('partials.post-card', ['post' => $post])</div>
    @empty
        <div class="col-12"><div class="card-soft p-5 text-center text-muted">Belum ada postingan publik.</div></div>
    @endforelse
</div>
<div class="mt-4 d-flex justify-content-center">{{ $posts->links() }}</div>
@endsection
