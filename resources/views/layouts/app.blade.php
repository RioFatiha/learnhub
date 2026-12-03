<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Jagoan IT - Platform Kursus Online Bidang Teknologi Informasi')</title>
    <meta name="description" content="@yield('meta_description', 'Platform kursus online bidang Teknologi Informasi dengan materi video dan kuis interaktif. Belajar sesuai ritmemu, pantau progresmu, dan raih sertifikat kelulusan.')">

    <!-- Google Fonts: Bricolage Grotesque, Plus Jakarta Sans, Inter, Manrope, Josefin Sans, Raleway, Cal Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,600;12..96,700&family=Cal+Sans&family=Inter:wght@400;500;600;700&family=Josefin+Sans:wght@600;700&family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,600;1,700;1,800&family=Raleway:wght@600;700&display=swap" rel="stylesheet">

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-white text-[#001623] min-h-screen flex flex-col font-sans antialiased selection:bg-[#007CB1] selection:text-white">
    <!-- Navbar -->
    @include('components.navbar')

    <!-- Flash Messages Container -->
    @if(session('success') || session('error') || session('danger') || session('warning') || session('info'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full relative z-40">
            @if(session('success'))
                <x-alert type="success" :message="session('success')" />
            @endif
            @if(session('error') || session('danger'))
                <x-alert type="danger" :message="session('error') ?? session('danger')" />
            @endif
            @if(session('warning'))
                <x-alert type="warning" :message="session('warning')" />
            @endif
            @if(session('info'))
                <x-alert type="info" :message="session('info')" />
            @endif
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
