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
    <link rel="stylesheet" href="{{ asset('css/StylenavBar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleFooter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleslider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleIndex.css') }}">
    <link rel="icon" type="image/x-icon" href="./img/Favicon/Contact.png">
    <link rel="stylesheet" href="{{asset('css/StyleContact.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="{{ asset('js/Scripts.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>Document</title>
</head>
<body>
<header class="header" id="header">
    <nav class="nav container">
        <a href="" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{route('homee')}}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Accueil</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ route('reservationn') }}" class="nav__link active-link">
                        <i class="fa-solid fa-house nav__icon active-link"></i>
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
                    <a href="{{route('contacttt')}}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
                        <span class="nav__name">Nous contacter</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Mes Reservation</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="" class="nav__link">
                        <i class="fa-solid fa-right-to-bracket nav__icon"></i>
                        <button class="btnInUp">Connexion / S'inscrire</button>
                    </a>
                </li>
            </ul>
        </div>
        <img src="{{ asset('images/img/perfil.png') }}" alt="" class="nav__img">
    </nav>
</header>
@csrf
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('account.update') }}" method="POST">
                @csrf
                <h3>Informations Personnelles</h3>
                <div class="form-group">
                    <label>Nom et Prénom</label>
                    <input type="text" name="NomPrenom" class="form-control" value="{{ $client->NomPrenom }}">
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresseCl" class="form-control" value="{{ $client->adresseCl }}">
                </div>
                <div class="form-group">
                    <label>Date de naissance</label>
                    <input type="date" name="dateNais" class="form-control" value="{{ $client->dateNais }}">
                </div>
                <div class="form-group">
                    <label>CIN</label>
                    <input type="text" name="cinCl" class="form-control" value="{{ $client->cinCl }}">
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="villeCl" class="form-control" value="{{ $client->villeCl }}">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>
        <div class="col-md-6">
            <form action="{{ route('account.changePassword') }}" method="POST">
                @csrf
                <h3>Changer le mot de passe</h3>
                <div class="form-group">
                    <label>Mot de passe actuel</label>
                    <input type="password" name="MotDePasseActul" class="form-control">
                </div>
                <div class="form-group">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="NouveauMotDePasse" class="form-control">
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="NouveauMotDePasse_confirmation" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            </form>
        </div>
    </div>
</div>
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
        <div id="developeurs">Développé par &nbsp;<a class="footer-link" href="#">Achraf Bourich</a></div>
    </div>
</footer>
</body>
</html>