<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="container py-5">
            <div class="mx-auto card card-vintage p-4 p-md-5" style="max-width: 460px;">
                <a class="d-block h4 text-decoration-none mb-4" href="{{ route('home') }}">{{ config('app.name') }}</a>
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
