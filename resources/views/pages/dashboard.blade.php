@extends('layout.app')
@section('title', 'Dashboard')

@section('content')
    <a href="{{ route('post.add') }}" class="btn blog-btn-accent mb-3 w-100">Create New Post</a>
    <div class="row">
        @foreach ($posts as $post)
            <div class="col-lg-12">
                <x-post :post="$post" :buttons="true" />
            </div>
        @endforeach
    </div>
    @if ($posts->lastPage() > 1)
        <div class="d-flex justify-content-center">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
