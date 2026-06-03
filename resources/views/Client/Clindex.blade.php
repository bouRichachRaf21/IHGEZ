<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
    <!-- Include your custom CSS files -->
    <link rel="stylesheet" href="{{ asset('css/StylenavBar.css') }}">
    <link rel="icon" type="image/x-icon" href="{{asset('images/img/Favicon/Compte.png')}}">

    <link rel="stylesheet" href="{{ asset('css/StyleFooter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleslider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleIndex.css') }}">
    <link rel="icon" type="image/x-icon" href="./img/Favicon/Contact.png">
    <link rel="stylesheet" href="{{asset('css/StyleContact.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="{{ asset('js/Scripts.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<header class="header" id="header">
    <nav class="nav container">
        <a href="" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
            

                <li class="nav__item">
                    <a href="{{route('homee')}}" class="nav__link active-link">
                        <i class="fa-solid fa-house nav__icon active-link"></i>
                        <span class="nav__name">Accueil</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('reservationn') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Réservation</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('aboutt')}}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('contactt')}}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
                        <span class="nav__name">Nous contacter</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('reservation.index')}}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Mes Reservation</span>
                    </a>
                </li>
                <div class="row-dropdown">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span><a href="{{ url('/account') }}">Déconnexion</a></span>
            </div>

            </ul>
        </div>
        <img src="{{ asset('img/perfil.png') }}" alt="" class="nav__img">
    </nav>
</header>
<section class="masthead">
    <div class="container-head">
        <div class="masthead-heading text-uppercase">Welcome, {{ Auth::user()->NomPrenom }}</div>
        <div class="masthead-subheading">Recherchez des offres sur des hôtels, des hébergements indépendants et plus encore</div>
    </div>
    <div class="formRese">
        <!-- Reservation form content goes here -->
    </div>
</section>

<section class="hotels" id="hotels">
    <h1 class="heading"><span>Hotels 5 Etoiles</span></h1>
    <div class="swiper hotels-slider">
        <div class="swiper-wrapper">
            @foreach ($fiveStarHotels as $hotel)
                <div class="swiper-slide box">
                    <img src="{{ asset('images/uploads/' . $hotel->ImageHotel) }}" alt="{{ $hotel->NomHotel }}">
                    <div class="content">
                        <h3>{{ $hotel->NomHotel }}</h3>
                        <div class="etoile">
                            @for ($i = 0; $i < $hotel->NbrEtoile; $i++)
                                ★
                            @endfor
                            <span> Etoiles</span>
                        </div>
                        <p>
                            <span class="fas fa-circle"></span> {{ $hotel->PaysHotel }}
                            <span class="fas fa-circle"></span> {{ $hotel->VilleHotel }}
                        </p>
                        <a href="{{ route('reservationHH', ['idHotel' => $hotel->idHotel]) }}" class="btn-reserver">Réservez cet hôtel</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="Hotels">
    <h1 class="heading"><span>Hotels</span></h1>
    <div class="Content">
        <div class="row">
            @foreach ($randomHotels as $hotel)
                <div class="Article">
                    <a class="Hotel-link" data-bs-toggle="modal" href="#{{ $hotel->idHotel }}">
                        <img class="img-fluid" src="{{ asset('images/uploads/' . $hotel->ImageHotel) }}" alt="{{ $hotel->NomHotel }}">
                    </a>
                    <div class="Hotel-caption">
                        <div class="Hotel-caption-heading">{{ $hotel->NomHotel }}</div>
                        <div class="Hotel-Etoile">
                            @for ($i = 0; $i < $hotel->NbrEtoile; $i++)
                                ★
                            @endfor
                        </div>
                        <div class="vile-pays-btn">
                            <div id="ville">{{ $hotel->VilleHotel }}</div>
                            <div id="Pays">{{ $hotel->PaysHotel }}</div>
                            <form method="get" action="{{ route('reservationHH', $hotel->idHotel) }}">
                                <button id="reserve-btn" type="submit">Reserve</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<footer class="Footer">
    <div class="FooterConte">
        <div class="Col">
            <span><a class="Logo" href="">IHGEZ<a></span>
            <div class="ContentFooter">
                <p>IHGEZ® est l’un des fournisseurs d’hébergements leaders dans le monde, offrant des services de réservation par l’intermédiaire de son propre réseau de sites Web.</p>
                <div class="footer-SocialMedia">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="Col">
            <span class="Heading-Footer">Liens</span>
            <div class="ContentFooter">
                <p><a href="" class="text-reset">Accueil</a></p>
                <p><a href="{{ route('reservationn') }}" class="text-reset">Hôtels</a></p>
                <p><a href="" class="text-reset">A propos</a></p>
                <p><a href="" class="text-reset">Nous contacter</a></p>
            </div>
        </div>
        <div class="Col">
            <span class="Heading-Footer">Contact</span>
            <div class="ContentFooter">
                <p><i class="fas fa-map-marker-alt me-3"></i> Avenue Lahboul, Bab Tizimi Sghir MEKNES</p>
                <p><i class="fas fa-phone me-3"></i> +212 5 35 53 35 91</p>
                <p><i class="fas fa-envelope me-3"></i> contact.istag@gmail.com</p>
            </div>
        </div>
    </div>
    <div class="Copyright">
        <div id="copyright">
            <a class="footer-link" href="#">IHGEZ &nbsp; </a> ©  All rights reserved.
        </div>
        <div id="developeurs">Développé par &nbsp;<a class="footer-link" href="#">Achraf Bourich</a>&nbsp;&nbsp;<a class="footer-link" href="#">Jawad Hechlaf</a></div>
    </div>
</footer>
<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/sweper.js') }}"></script>
</body>
</html>
