@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<header class="header" id="header">
    <nav class="nav container">
        <a href="{{route('home')}}" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{route('home')}}" class="nav__link active-link">
                        <i class="fa-solid fa-house nav__icon active-link"></i>
                        <span class="nav__name">Accueil</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('reservation') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Réservation</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('about') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('contact') }}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
                        <span class="nav__name">Nous contacter</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('account') }}" class="nav__link">
                        <i class="fa-solid fa-right-to-bracket nav__icon"></i>
                        <button class="btnInUp">Connexion / S'inscrire</button>
                    </a>
                </li>
            </ul>
        </div>
        <img src="{{ asset('img/perfil.png') }}" alt="" class="nav__img">
    </nav>
</header>
<section class="masthead">
    <div class="container-head">
        <div class="masthead-heading text-uppercase">Trouvez votre prochain séjour</div>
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
                        <a href="{{ route('reservationH', ['idHotel' => $hotel->idHotel]) }}" class="btn-reserver">Réservez cet hôtel</a>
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
                            <form method="get" action="{{ route('reservationH', $hotel->idHotel) }}">
                                <button id="reserve-btn" type="submit">Reserve</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
