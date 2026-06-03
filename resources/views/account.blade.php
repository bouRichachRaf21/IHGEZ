@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<script src="{{ asset('js/sweetalert.js') }}"></script>

@if(session('LoginFailed') && session('LoginFailed') != "")
    <script>swal('{{ session('LoginFailed') }}', '', 'error');</script>
    @php
        session()->forget('LoginFailed');
    @endphp
@endif
@if(session('EnregistreSucces') && session('EnregistreSucces') != "")
    <script>swal('{{ session('EnregistreSucces') }}', '', 'success');</script>
    @php
        session()->forget('EnregistreSucces');
    @endphp
@endif
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">

<header class="header" id="header">
    <nav class="nav container">
        <a href="{{route('home')}}" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{ route('home') }}" class="nav__link">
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
                    <a href="{{ route('login') }}" class="nav__link">
                        <i class="fa-solid fa-right-to-bracket nav__icon active"></i>
                        <button class="btnInUp active">Connexion / S'inscrire</button>
                    </a>
                </li>
            </ul>
        </div>
        <img src="{{ asset('img/perfil.png') }}" alt="" class="nav__img">
    </nav>
</header>

<link rel="stylesheet" href="{{ asset('css/StyleForms.css') }}">

<div class="cont">
    <div class="forms-container">
        <div class="signin-signup">
            <form action="{{ route('signin') }}" class="sign-in-form" method="post">
                @csrf
                <h2 class="title">Connexion</h2>
                <div class="input-field" id="IdentLogin">
                    <i class="fas fa-envelope"></i>
                    <input type="email" placeholder="Email" name="InEmail" required />
                </div>
                
                <div class="input-field" id="PassLogin">
                    <i class="fas fa-lock"></i>
                    <i class="far fa-eye" id="togglePassword" onclick="toggleSignin()"></i>
                    <input type="password" placeholder="Mot de passe" id="passw" name="Password" required />
                </div>
                <a id="ForgetPass" href="{{ url('/reset-password/check-email') }}">Mot de passe oublié?</a>
                <input type="submit" value="Se connecter" class="btn solid" />
            </form>

            <form action="{{ route('signup') }}" class="sign-up-form" method="post">
                @csrf
                <h2 class="title">S'inscrire</h2>
                <div class="input-field">
                    <i class="fas fa-user"></i>
                    <input type="text" placeholder="Nom et Prénom" name="NomPrenom" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-envelope"></i>
                    <input type="email" placeholder="Email" name="UpEmail" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <i class="far fa-eye" id="togglePassword1" onclick="toggleSignup()"></i>
                    <input type="password" placeholder="Mot de passe" name="Pass1" id="Password1" required />
                </div>
                <div class="input-field">
                    <i class="fas fa-lock"></i>
                    <i class="far fa-eye" id="togglePassword2" onclick="toggleSignUp()"></i>
                    <input type="password" placeholder="Confirmez le mot de passe" name="Pass1_confirmation" id="Password2" required />
                </div>
                <div class="g-recaptcha" data-sitekey="6LdtVS4gAAAAANYJf9MMd8EbNYynXnP0M9KbtGcc"></div>
                <input type="submit" class="btn" value="S'inscrire" />
            </form>
        </div>
    </div>

    <div class="panels-container">
        <div class="panel left-panel">
            <div class="content">
                <h3>Nouveau ici ?</h3>
                <p>
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit. Debitis,
                    ex ratione. Aliquid!
                </p>
                <button class="btn transparent" id="sign-up-btn">S'inscrire</button>
            </div>
            <img src="images/img/log.svg" class="image" alt="Login"/>
        </div>
        <div class="panel right-panel">
            <div class="content">
                <h3>Un de nous ?</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Nostrum
                    laboriosam ad deleniti.
                </p>
                <button class="btn transparent" id="sign-in-btn">Connexion</button>
            </div>
            <img src="images/img/register.svg" class="image" alt="register"/>
        </div>
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/sweetalert.js') }}"></script>
@endsection
