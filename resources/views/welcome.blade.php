<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ __('Welcome') }} - {{ config('app.name', 'Laravel') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col items-center bg-canvas p-6 text-ink lg:justify-center lg:p-8">
        <header class="mb-6 w-full max-w-[335px] text-sm not-has-[nav]:hidden lg:max-w-4xl">
            @if (Route::has('login'))
                <nav class="flex items-center justify-end gap-4">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-block cursor-pointer rounded-md px-4 py-2 text-sm text-ink hover:text-forest">
                                Log out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-block rounded-md px-4 py-2 text-sm text-ink hover:text-forest">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="mc-btn">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>
        <div class="flex w-full items-center justify-center lg:grow">
            <main class="flex w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-md border border-line lg:max-w-4xl lg:flex-row">
                <div class="flex-1 bg-surface p-6 pb-10 lg:p-16">
                    <p class="flex items-center gap-2 text-sm font-medium text-forest">
                        <x-app-logo-icon class="size-4" /> {{ config('app.name', 'Laravel') }}
                    </p>
                    <h1 class="mt-4 font-serif text-4xl leading-tight font-semibold lg:text-5xl">Your campus, wherever you learn.</h1>
                    <p class="mt-4 max-w-md text-muted">Find the courses your instructors publish, follow the lessons at your own pace, and keep track of what you've completed.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('courses.index') }}" class="mc-btn">Browse courses</a>
                        @else
                            <a href="{{ route('register') }}" class="mc-btn">Create an account</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center rounded-md border border-line px-4 py-2 text-sm font-medium hover:border-forest hover:text-forest">Log in</a>
                        @endauth
                    </div>
                </div>
                <div class="flex aspect-[335/220] w-full shrink-0 items-center justify-center bg-forest text-on-forest lg:aspect-auto lg:w-[360px]">
                    <x-app-logo-icon class="size-28 opacity-90 lg:size-36" />
                </div>
            </main>
        </div>
        <footer class="mt-6 w-full max-w-[335px] text-center text-xs text-muted lg:max-w-4xl">
            {{ config('app.name', 'Laravel') }} · Your campus, wherever you learn.
        </footer>
    </body>
</html>
