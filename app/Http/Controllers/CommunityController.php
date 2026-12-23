<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostReport;
use App\Models\User;
use App\Notifications\FloristNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CommunityController extends Controller
{
    public function index(Request $request)
    {
        $q = Post::published()
            ->with(['user', 'category'])
            ->withCount(['likes', 'visibleComments']);

        if ($search = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('title', 'like', "%{$search}%")->orWhere('body', 'like', "%{$search}%"));
        }
        if ($request->filled('category')) {
            $q->where('post_category_id', $request->category);
        }

        if ($request->sort === 'popular') {
            $q->orderByDesc('likes_count')->orderByDesc('views_count');
        } else {
            $q->latest();
        }

        $posts = $q->paginate(9)->withQueryString();
        $liked = auth()->check()
            ? Like::where('user_id', auth()->id())->pluck('post_id')->all()
            : [];
        $categories = PostCategory::withCount(['posts' => fn ($w) => $w->published()])->orderBy('name')->get();

        return view('public.community', compact('posts', 'liked', 'categories'));
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published' && (!auth()->check() || (auth()->id() !== $post->user_id && !auth()->user()->isAdmin()))) {
            abort(404);
        }

        $post->increment('views_count');
        $post->load(['user.store', 'category', 'visibleComments.user'])->loadCount(['likes', 'visibleComments']);

        $isLiked = auth()->check()
            ? Like::where('post_id', $post->id)->where('user_id', auth()->id())->exists()
            : false;

        $alreadyReported = auth()->check()
            ? PostReport::where('post_id', $post->id)->where('user_id', auth()->id())->where('status', 'pending')->exists()
            : false;

        $related = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->post_category_id, fn ($w) => $w->where('post_category_id', $post->post_category_id))
            ->with('category')
            ->withCount(['likes', 'visibleComments'])
            ->latest()
            ->take(3)
            ->get();

        return view('public.community-show', compact('post', 'isLiked', 'alreadyReported', 'related'));
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $cat = PostCategory::find($data['post_category_id']);
        $data['type'] = $cat ? $cat->slug : 'inspirasi';
        $data['slug'] = Post::uniqueSlug($data['title']);
        $data['status'] = 'published';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('community', 'public');
        }

        $post = $request->user()->posts()->create($data);
        return redirect()->route('community.show', $post)->with('success', 'Postingan berhasil dipublikasikan!');
    }

    public function edit(Request $request, Post $post)
    {
        abort_unless($request->user()->isAdmin() || $post->user_id === $request->user()->id, 403);
        return view('public.community-edit', [
            'post' => $post,
            'categories' => PostCategory::orderBy('name')->get(),
        ]);
    }

    public function update(PostRequest $request, Post $post)
    {
        abort_unless($request->user()->isAdmin() || $post->user_id === $request->user()->id, 403);
        $data = $request->validated();
        $cat = PostCategory::find($data['post_category_id']);
        $data['type'] = $cat ? $cat->slug : $post->type;

        if ($request->hasFile('image')) {
            if ($post->image && !str_starts_with($post->image, 'images/')) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('community', 'public');
        }

        $post->update($data);
        return redirect()->route('community.show', $post)->with('success', 'Postingan berhasil diperbarui.');
    }

    public function destroy(Request $request, Post $post)
    {
        abort_unless($request->user()->isAdmin() || $post->user_id === $request->user()->id, 403);
        $post->delete();
        if (str_contains(url()->previous(), '/komunitas/' . $post->id)) {
            return redirect()->route('community')->with('success', 'Postingan berhasil dihapus.');
        }
        return back()->with('success', 'Postingan berhasil dihapus.');
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);
        Comment::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'body' => strip_tags($data['body']),
            'is_hidden' => false,
        ]);

        if ($post->user_id !== $request->user()->id && $post->user) {
            $post->user->notify(new FloristNotification(
                'Komentar Baru',
                $request->user()->name . ' mengomentari "' . Str::limit($post->title, 40) . '"',
                route('community.show', $post, false),
                'fa-comment'
            ));
        }

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function commentDestroy(Request $request, Comment $comment)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $comment->user_id === $user->id || $comment->post?->user_id === $user->id, 403);
        $comment->delete();
        return back()->with('success', 'Komentar dihapus.');
    }

    public function like(Request $request, Post $post)
    {
        $existing = Like::where(['post_id' => $post->id, 'user_id' => $request->user()->id])->first();
        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            Like::create(['post_id' => $post->id, 'user_id' => $request->user()->id]);
            $liked = true;
            if ($post->user_id !== $request->user()->id && $post->user) {
                $post->user->notify(new FloristNotification(
                    'Postingan Disukai',
                    $request->user()->name . ' menyukai "' . Str::limit($post->title, 40) . '"',
                    route('community.show', $post, false),
                    'fa-heart'
                ));
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'count' => $post->likes()->count(),
            ]);
        }

        return back();
    }

    public function report(Request $request, Post $post)
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $exists = PostReport::where('post_id', $post->id)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'Anda sudah melaporkan postingan ini dan sedang ditinjau admin.');
        }

        PostReport::create([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'reason' => $data['reason'],
            'description' => isset($data['description']) ? strip_tags($data['description']) : null,
            'status' => 'pending',
        ]);

        foreach (User::where('role', 'admin')->get() as $admin) {
            $admin->notify(new FloristNotification(
                'Laporan Konten Baru',
                'Postingan "' . Str::limit($post->title, 35) . '" dilaporkan: ' . $data['reason'],
                route('admin.community', [], false),
                'fa-flag'
            ));
        }

        return back()->with('success', 'Terima kasih, laporan Anda telah dikirim kepada tim admin untuk ditinjau.');
    }
}
