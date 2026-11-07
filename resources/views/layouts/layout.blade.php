<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AstraMU')</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <script>
        (function () {
            try {
                if (window.innerWidth >= 1024) {
                    document.documentElement.classList.add('sidebar-open');
                }
            } catch (e) {
                document.documentElement.classList.add('sidebar-open');
            }
        })();

         window.__ROUTES__ = {
            // Parameter {room} diisi placeholder; JS menukarnya dengan kode
            // ruangan. String kosong tidak lagi valid sebagai parameter rute
            // di Laravel 12 (UrlGenerationException).
            roomUploadImage: "{{ route('room.upload.image', ['room' => '__ROOM__']) }}",
            roomDeleteImage: "{{ route('room.delete.image', ['room' => '__ROOM__']) }}",
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {!! ToastMagic::styles() !!}


</head>

<body>
    @include('components.sidebar')

    <!-- Overlay untuk menutup sidebar di layar kecil -->
    <div id="app-backdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-[1px] lg:hidden"></div>

    @include('components.topbar')

    <div id="app-content" class="min-h-screen flex flex-col">
        <main class="w-full pt-20 px-4 sm:px-8 pb-10 flex-1">
            @yield('content')
        </main>
    </div>

    {!! ToastMagic::scripts() !!}
    @stack('scripts')
</body>

</html>