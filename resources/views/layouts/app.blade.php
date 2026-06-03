<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
    <!-- Include your custom CSS files -->
    <link rel="stylesheet" href="{{ asset('css/StylenavBar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleFooter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleslider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleIndex.css') }}">
    <link rel="icon" type="image/x-icon" href="./img/Favicon/Contact.png">
    <link rel="stylesheet" href="{{asset('css/StyleContact.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="{{ asset('js/Scripts.js') }}"></script>
    <title>@yield('title', 'Accueil')</title>
</head>
<body>
    @yield('content')
    @include('partials.footer')
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/sweper.js') }}"></script>
</body>
</html>
