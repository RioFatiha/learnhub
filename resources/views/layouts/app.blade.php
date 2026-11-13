<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LearnHub - Platform Belajar Online & Gamifikasi')</title>
    <meta name="description" content="@yield('meta_description', 'Tingkatkan keahlian digitalmu dengan kursus berkualitas dan raih sertifikat kompetensi berbasis gamifikasi di LearnHub.')">

    <!-- Google Fonts: Inter & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-dark-950 text-white min-h-screen flex flex-col font-sans antialiased selection:bg-primary-600 selection:text-white">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Flash Messages Container -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <x-alert type="success" :message="session('success')" />
        </div>
    @endif
    @if(session('error') || session('danger'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <x-alert type="danger" :message="session('error') ?? session('danger')" />
        </div>
    @endif
    @if(session('warning'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <x-alert type="warning" :message="session('warning')" />
        </div>
    @endif
    @if(session('info'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
            <x-alert type="info" :message="session('info')" />
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer -->
    @include('components.footer')

    @stack('scripts')
</body>
</html>
