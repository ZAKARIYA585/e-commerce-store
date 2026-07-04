<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <main class="store-shell">
            <section class="store-card">
                <div class="store-card__header p-4 p-md-5 d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
                    <div>
                        <div class="store-kicker mb-2">Laravel 12 Installation</div>
                        <h1 class="store-title mb-0">{{ config('app.name') }}</h1>
                    </div>
                    <span class="status-seal">Module 1 Ready</span>
                </div>

                <div class="p-4 p-md-5">
                    <p class="store-copy mb-4">
                        The retail general store foundation is installed with Laravel 12, PHP 8.3 support,
                        MySQL configuration, Vite, and Bootstrap 5. Feature modules will be built in order.
                    </p>

                    <div class="row g-4">
                        <div class="col-md-7">
                            <h2 class="h4 mb-3">Next Module</h2>
                            <p class="module-list mb-0">
                                Module 2 will add registration, login, logout, remember me,
                                password reset structure, profile update, and change password.
                            </p>
                        </div>
                        <div class="col-md-5 text-md-end">
                            <a class="btn btn-vintage px-4" href="https://laravel.com/docs/12.x" target="_blank" rel="noreferrer">
                                Laravel 12 Docs
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
