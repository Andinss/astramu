<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'AstraMU')</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {!! ToastMagic::styles() !!}
</head>

<body>
    



 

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