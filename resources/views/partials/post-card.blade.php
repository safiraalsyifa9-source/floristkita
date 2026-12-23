@php
    $isLiked = isset($liked) && in_array($post->id, $liked, true);
@endphp
<article class="card-soft card-post h-100 overflow-hidden d-flex flex-column">
    @if ($post->image_url)
        <a href="{{ route('community.show', $post) }}">
            <img src="{{ $post->image_url }}" class="post-card-img" alt="{{ $post->title }}" loading="lazy">
        </a>
    @endif
    <div class="p-3 d-flex flex-column flex-fill">
        <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
            <span class="badge-soft text-truncate">{{ $post->category->name ?? ucfirst($post->type) }}</span>
            <small class="text-muted text-nowrap">{{ $post->created_at->diffForHumans() }}</small>
        </div>
        <h6 class="mb-2 lh-sm" style="font-size:1.02rem">
            <a href="{{ route('community.show', $post) }}" class="text-decoration-none" style="color:var(--rose-deep)">{{ $post->title }}</a>
        </h6>
        <p class="small text-muted mb-3 flex-fill">{{ \Illuminate\Support\Str::limit($post->body, 110) }}</p>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color:var(--border-soft)!important">
            <a href="{{ route('author.show', $post->user) }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark min-w-0">
                <span class="avatar-circle" style="width:28px;height:28px;font-size:0.68rem">{{ $post->user->initials() }}</span>
                <span class="small fw-medium text-truncate">{{ $post->user->name }}</span>
            </a>
            <div class="d-flex align-items-center gap-2 small text-muted">
                <span><i class="{{ $isLiked ? 'fa-solid text-danger' : 'fa-regular' }} fa-heart"></i> {{ $post->likes_count ?? $post->likes()->count() }}</span>
                <span><i class="fa-regular fa-comment"></i> {{ $post->visible_comments_count ?? $post->comments_count ?? 0 }}</span>
            </div>
        </div>
    </div>
</article>
