@extends('layouts.app')
@section('title', 'Edit Postingan')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-soft p-4">
            <h3 class="mb-3">Edit Postingan Komunitas</h3>
            <form method="POST" action="{{ route('community.update', $post) }}" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul</label>
                    <input name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Komunitas</label>
                    <select name="post_category_id" class="form-select" required>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('post_category_id', $post->post_category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Isi Postingan</label>
                    <textarea name="body" rows="6" class="form-control" required>{{ old('body', $post->body) }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold">Ganti Gambar (opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*" data-preview="#editPostPrev">
                    <img id="editPostPrev" src="{{ $post->image_url }}" class="{{ $post->image_url ? '' : 'd-none' }} rounded-3 mt-2" style="max-height:200px" alt="">
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-rose"><i class="fa-solid fa-floppy-disk me-1"></i>Simpan Perubahan</button>
                    <a href="{{ route('community.show', $post) }}" class="btn btn-cream">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
