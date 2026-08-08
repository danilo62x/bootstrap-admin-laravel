<!DOCTYPE html>
<html lang="pt-BR" :class="{ 'dark': $store.ui.darkMode }" :data-bs-theme="$store.ui.darkMode ? 'dark' : 'light'" x-data>
<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.webmanifest" />
    <meta name="theme-color" content="#465fff" />
    <title>{{ isset($pageTitle) ? $pageTitle . ' — ' : '' }}Bootstrap Admin Template</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
    <script src="{{ asset('js/icons.js') }}"></script>
    @stack('head')
</head>
<body>
    {{ $slot ?? '' }}
    @yield('content')
    @stack('scripts')
</body>
</html>
