<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
    <!-- Swiper CSS pour le carousel responsive -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <title>{{ config('app.name', 'Truxtify') }}</title>


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/head.css', 'resources/css/index.css', 'resources/js/header.js', 'resources/js/popup.js'])
    <script>
        window.user = @json(auth()->user());
    </script>
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('partials.header')


        @include('partials.section')

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
        {{-- mon footer perso --}}
        @include('partials.footer')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ho+j7jyWK8fNQstNTCCOY+0oNbJjYrrldPf8l+csJoVoJpsLn/4MRISqyPSHt7P7" crossorigin="anonymous">
    </script>
    <!-- Swiper JS pour le carousel responsive -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>


</html>
