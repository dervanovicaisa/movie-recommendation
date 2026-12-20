<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Movies Tracker'))</title>

    @include('layouts.fonts')
    @include('layouts.style')
    @stack('styles')
</head>

<body>
    <div id="app">

        @include('layouts.nav')

        <main>
            @yield('content')
        </main>

        @include('layouts.footer')

    </div>

    @include('layouts.scripts')

    @stack('scripts')
</body>
</html>
