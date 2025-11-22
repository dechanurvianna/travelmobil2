<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarGoTravel</title>

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    @include('frontend.layout.navbar')

    <main>
        @yield('content')
    </main>

    @include('frontend.layout.footer')

</body>
</html>
