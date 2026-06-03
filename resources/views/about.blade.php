@extends('layouts.app')
@section('title', 'À Propos')
@section('content')
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<header class="header" id="header">
    <nav class="nav container">
        <a href="{{route('home')}}" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{route('home')}}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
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
                    <a href="{{ route('about') }}" class="nav__link active-link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('contact') }}" class="nav__link">
                        <i class="fa-solid fa-house nav__icon active-link"></i>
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
<link rel="stylesheet" href="{{ asset('css/About.css') }}">
<section class="about">
    <div class="site-about">
        <div class="content">
            <div class="img-about">
                <img src="{{ asset('images/img/About.svg') }}" alt="">
            </div>
            <div class="about-body">
                <h1 class="heading">À propos &nbsp;<span> IHGEZ®</span></h1>
                <p>IHGEZ® est l’un des fournisseurs d’hébergements leaders dans le monde, 
                    offrant des services de réservation par l’intermédiaire de son propre réseau de sites Web.</p>
                <p>L'équipe a tenu à rendre le site facile et simple pour tous les utilisateurs.</p>
                <p>Vous pouvez suivre nos nouveaux services via les sites de réseaux sociaux.</p>
                <div class="About-SocialMedia">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="Team-Work">
        <div class="content">
            <div class="team-body">
                <h1 class="heading">Équipe &nbsp;<span> IHGEZ®</span></h1>
                <p>IHGEZ® est composée par développeur.</p>
                <div class="developers">
                    <a href="https://www.instagram.com/ashraf_bourish21?igsh=emswc2ZwNzUxcHpp">
                        <div class="card-developer">
                            <div class="img-name">
                                <img src="{{ asset('images/img/achraf.jpg') }}" alt="">
                                <span class="name-dev">Ashraf Bourish</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="img-team">
                <img src="{{ asset('images/img/Team.svg') }}" alt="">
            </div>
        </div>
    </div>
    <div class="Place">
        <div class="content">
            <div class="Place-map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d3311.66511444676!2d-5.563982830452488!3d33.898277632430506!3m2!1i1024!2i768!4f13.1!2m1!1sIstag%20bab%20tizimi%2Cmeknes!5e0!3m2!1sen!2sus!4v1656335782132!5m2!1sen!2sus" width="550" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="Place-body">
                <h1 class="heading">Notre emplacement</h1>
                <p>Voulez-vous nous rendre visite?</p>
                <div class="ContentFooter">
                    <p><i class="fas fa-map-marker-alt me-3"></i> Avenue Nakhil 4, AZROU</p>
                    <p><i class="fas fa-phone me-3"></i> +212 7 73 15 11 32</p>
                    <p><i class="fas fa-envelope me-3"></i>achrafbourich1182@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
