@extends('layouts.app')
@section('title', 'Nous contacter')
@section('content')
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="{{ asset('js/sweetalert.js') }}"></script>

@if(session('SendSucces') && session('SendSucces') != "")
    <script>swal('{{ session('SendSucces') }}', '', 'success');</script>
    @php
        session()->forget('SendSucces');
    @endphp
@endif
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
                    <a href="{{ route('about') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('contact') }}" class="nav__link active-link">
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
<div class="background">
        <div class="contai">
            <div class="screen">
                <div class="screen-header">
                    <div class="screen-header-left">
                        <div class="screen-header-button close"></div>
                        <div class="screen-header-button maximize"></div>
                        <div class="screen-header-button minimize"></div>
                    </div>
                    <div class="screen-header-right">
                        <div class="screen-header-ellipsis"></div>
                        <div class="screen-header-ellipsis"></div>
                        <div class="screen-header-ellipsis"></div>
                    </div>
                </div>
                <div class="screen-body">
                    <div class="screen-body-item left">
                        <div class="app-title">
                            <span>CONTACTEZ</span>
                            <span>NOUS</span>
                        </div>
                        <div class="ontact-information">
                            <div class="info info-email">
                                <i class="fas fa-envelope"></i>
                                <span>ihgez@gmail.com</span>
                            </div>
                            <div class="info info-location">
                                <i class="fas fa-map-marker-alt me-3"></i>
                                <span>Avenue Lahboul, Bab Tizimi Sghir MEKNES</span>
                            </div>
                            <div class="info info-phone">
                                <i class="fas fa-phone me-3"></i>
                                <span>+212 5 35 53 35 91</span> 
                            </div>
                        </div>
                    </div>

                    <div class="screen-body-item">
                        <div class="app-form">
                            <form action="{{ url('/contact') }}" method="POST" id="cont-form">
                                @csrf
                                <div class="app-form-group">
                                    <i class="fas fa-user"></i>
                                    <input type="text" class="app-form-control" name="NomPrenom" placeholder="Nom et Prénom">
                                </div>
                                <div class="app-form-group">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" class="app-form-control" name="Email" placeholder="Email">
                                </div>
                                <div class="app-form-group">
                                    <i class="fa-solid fa-phone"></i>
                                    <input type="text" class="app-form-control" name="Phone" placeholder="Numéro de téléphone">
                                </div>
                                <div class="app-form-group message">
                                    <i class="fa-solid fa-message"></i>
                                    <textarea name="Message" id="Message" cols="30" rows="10" placeholder="Message"></textarea>
                                </div>
                                <div class="buttons">
                                    <input type="submit" value="Envoyer" name="Envoyer" id="Envoyer">
                                    <input type="reset" value="Annuler" id="Annuler">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
