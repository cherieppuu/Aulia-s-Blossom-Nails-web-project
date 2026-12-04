<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aulia\'s Blossom Nails')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Font Awesome untuk Ikon Media Sosial & Navigasi -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>


    {{-- ekstrak navbar --}}
    @include('partials.nav_admin')

    {{-- main content --}}
    <main>
        @yield('content')
    </main>


</body>

</html>
