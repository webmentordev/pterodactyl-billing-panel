<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/rust-dedicated-favicon.png') }}" type="image/x-icon">

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}

    @production
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-4JHNXFWX2E"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', 'G-4JHNXFWX2E');
        </script>
    @endproduction
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <x-turnstile.scripts />
    @livewireStyles
</head>

<body class="font-sans antialiased" x-data="{ open: true }">
    <main>
        {{ $slot }}
    </main>
    @livewireScripts
</body>

</html>