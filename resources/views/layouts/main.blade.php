<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Only Cars')</title>
    <link rel="shortcut icon" href="{{ asset('images/logoHitam.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @vite('resources/css/app.css')
</head>
<body class="bg-white overflow-x-hidden min-h-screen flex flex-col">
    
    @include('layouts.navbar')

    <div>
        @yield('hero')
    </div>

    <main class="flex-grow p-5 m-5">
        @yield('content')
    </main>

    @include('layouts.footer')
</body>
</html>
