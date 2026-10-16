@extends('layout.app')

@section('title', 'Edit Post')

@section('content')
    <h3 class="form-title-page mb-4 text-center">Edit Post</h3>
    <form method="POST" action="{{ route('post.edit.submit', $post->id) }}">
        @csrf
        @session('success')
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endsession
        <div class="mb-3">
            <label for="Title" class="form-label">Title :</label>
            <input type="text" class="form-control" id="Title" name="title" value="{{ $post->title }}">
            @error('title')
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="AuthorName" class="form-label">Author Name :</label>
            <input type="text" class="form-control" id="AuthorName" name="author_name" value="{{ $post->author_name }}">
            @error('author_name')
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="Body" class="form-label">Body :</label>
            <textarea class="form-control" id="Body" name="body" rows="3">{{ $post->body }}</textarea>
            @error('body')
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn blog-form-submit py-2">Submit</button>
    </form>
@endsection
