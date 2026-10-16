<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    @vite(['resources/scss/style.scss', 'resources/js/app.js'])
</head>

<body>

    @unless (View::hasSection('hide-navbar'))
        <x-navbar />
    @endunless

    <div class="container {{ View::hasSection('no-margin') ? '' : 'mt-5' }}">
        @yield('content')
    </div>

</body>

</html>
