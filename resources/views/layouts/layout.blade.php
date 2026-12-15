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

    <!-- Tombol buka/tutup sidebar — di tengah tepi kanan sidebar -->
    <button type="button" id="sidebar-toggle" data-sidebar-toggle aria-controls="app-sidebar" aria-expanded="false"
        aria-label="Buka atau tutup menu navigasi"
        class="fixed top-1/2 z-[46] flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 shadow-md hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">
        <span class="sidebar-toggle-icon flex items-center justify-center">
            <i class="ri-arrow-right-s-line text-[20px]"></i>
        </span>
    </button>

    <!-- Overlay untuk menutup sidebar di layar kecil.
         z-index sengaja di atas semua elemen konten (SlimSelect .ss-content
         = 10000, tooltip kalender jadwal = 10000, modal = 70) tapi di bawah
         sidebar (10100) dan tombol toggle (10200), supaya seluruh isi
         halaman benar-benar ikut teredup. -->
    <div id="app-backdrop" class="fixed inset-0 z-[10050] bg-slate-900/40 backdrop-blur-[1px] lg:hidden"></div>

    @include('components.topbar')

    <div id="app-content" class="min-h-screen flex flex-col">
        <main class="w-full pt-20 px-4 sm:px-8 pb-10 flex-1">
            @yield('content')
        </main>
    </div>

    <script type="application/json" id="server-error-keys">@json(isset($errors) ? $errors->keys() : [])</script>

    {!! ToastMagic::scripts() !!}
    @stack('scripts')
</body>

</html>