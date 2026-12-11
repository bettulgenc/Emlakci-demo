<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>@yield('title', 'Güven Emlak')</title>
    <meta name="description" content="@yield('description', 'Güven Emlak: satılık ve kiralık ilanlar, projeler ve uzman danışmanlar.')">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/main.js') }}" defer></script>
    <script src="{{ asset('js/key-cursor.js') }}" defer></script>
    <script src="{{ asset('js/gallery.js') }}" defer></script>
    @stack('scripts')
</head>
<body>
    <a class="skip-link" href="#icerik">İçeriğe geç</a>

    @include('partials.navbar')

    <main id="icerik">
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="key-cursor" id="keyCursor" aria-hidden="true">
        <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="9" r="5"/>
            <path d="M13 13 27 27M21 21l3-3M24 24l3-3"/>
        </svg>
    </div>
</body>
</html>