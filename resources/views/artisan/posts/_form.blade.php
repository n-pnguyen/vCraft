@csrf
@isset($post) @method('PUT') @endisset

<label class="post-field">Tiêu đề
    <input name="title" value="{{ old('title', $post->title ?? '') }}" maxlength="200" required>
    @error('title')<span class="post-field__error">{{ $message }}</span>@enderror
</label>

<label class="post-field">Tóm tắt
    <textarea name="excerpt" rows="3" maxlength="300">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
    @error('excerpt')<span class="post-field__error">{{ $message }}</span>@enderror
</label>

<label class="post-field">Nội dung câu chuyện
    <textarea name="body" rows="16" maxlength="50000" required>{{ old('body', $post->body ?? '') }}</textarea>
    @error('body')<span class="post-field__error">{{ $message }}</span>@enderror
</label>

<label class="post-check">
    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', isset($post) && $post->published_at !== null))>
    Công khai bài viết trên showroom
</label>

<div class="post-actions">
    <button class="btn" type="submit">Lưu bài viết</button>
    <a class="btn btn--outline" href="{{ route('artisan.posts.index') }}">Hủy</a>
</div>
