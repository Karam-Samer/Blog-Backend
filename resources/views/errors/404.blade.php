@extends('layout.app')

@section('title', '404 Not Found')
@section('hide-navbar', true)
@section('no-margin', true)
@section('content')
    <div class="d-flex justify-content-center align-items-center flex-column vh-100">
        <h1 class="text-danger">404 Page Not Found</h1>
        <p class="text-muted">The page you are looking for does not exist.</p>
    </div>
@endsection
