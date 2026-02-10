<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Inline style to set the HTML background color --}}
    <style>
        html {
            background-color: oklch(1 0 0);
        }
    </style>

    <title inertia>{{ config('app.name', 'Laravel') }}</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">

    @routes
    @viteReactRefresh
        @php
            $component = $page['component'];
            $parts = explode('/', $component);
            $module = $parts[0]; // Mantener el case original (ej: Auth)
            $page_name = implode('/', array_slice($parts, 1));
            $componentPath = "resources/js/features/{$module}/pages/{$page_name}.tsx";
        @endphp
    @vite(['resources/js/app.tsx', $componentPath])
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>