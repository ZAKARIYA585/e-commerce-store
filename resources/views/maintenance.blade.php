<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Maintenance - {{ \App\Models\Setting::getValue('store_name', config('app.name')) }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="container py-5 min-vh-100 d-flex align-items-center justify-content-center">
            <section class="card card-vintage p-5 text-center" style="max-width: 680px;">
                <div class="kicker mb-2">Maintenance Mode</div>
                <h1 class="store-title mb-3" style="font-size: clamp(2.2rem, 7vw, 4rem);">Store will be back soon.</h1>
                <p class="lead text-muted mb-0">{{ $message }}</p>
            </section>
        </main>
    </body>
</html>
