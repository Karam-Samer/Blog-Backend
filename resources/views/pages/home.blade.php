@extends('layout.app')
@section('title', 'Home')
@section('content')
    <div class="row">
        @foreach ($posts as $post)
            <div class="col-lg-12">
                <x-post :post="$post" :buttons="false" />
            </div>
        @endforeach
    </div>
    @if ($posts->lastPage() > 1)
        <div class="d-flex justify-content-center">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @endif

@endsection
