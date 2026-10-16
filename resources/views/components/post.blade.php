<div class="blog-post-card">
    <div class="row">
        @if ($post->deleted_at != null)
            <span class="badge text-bg-danger blog-post-badge">Deleted</span>
        @endif
        <div class="col-lg-2">
            <div class="text-center">
                <img src="https://via.placeholder.com/150" alt="" class="blog-post-avatar">
                <h5 class="blog-post-author fs-5 mt-2">{{ $post->author_name }}</h5>
            </div>
        </div>
        <div class="col-lg-10">
            <div>
                <h5 class="blog-post-title fw-bold">{{ $post->title }}</h5>
                <h6 class="blog-post-date">{{ $post->created_at }}</h6>
                <p class="blog-post-body">{{ $post->body }}</p>
                @if ($buttons == true)
                    <div class="blog-post-actions">
                        @if ($post->deleted_at == null)
                            <a href="{{ route('post.edit', $post->id) }}" class="btn blog-btn-outline px-3">Edit</a>
                            <a href="{{ route('post.delete', $post->id) }}" class="btn blog-btn-danger-outline px-3 delete-post"
                                data-id="{{ $post->id }}">Delete</a>
                        @else
                            <a href="{{ route('post.restore', $post->id) }}" class="btn blog-btn-restore px-3"
                                onClick="restorePost({{ $post->id }})">Restore</a>
                        @endif
                        <a href="{{ route('post.force_delete', $post->id) }}" class="btn blog-btn-danger-outline px-3"
                            onClick="forceDeletePost({{ $post->id }})">Force Delete</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
