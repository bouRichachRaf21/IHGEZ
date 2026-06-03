<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
    <link rel="icon" type="image/x-icon" href="./img/Favicon/FaviconInUp.png">
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="./js/sweetalert.js"></script>
    <script src="./js/togglePassword.js"></script>
    <link rel="stylesheet" href="./css/StylenavBar.css">
    <link rel="stylesheet" href="./css/StyleFooter.css">
    <link rel="stylesheet" href="./css/StyleFormAdmin.css">
    <title>Admin Se connecter</title>
</head>
<body>
<header class="header" id="header">
    <nav class="nav container">
        <a href="{{ url('/') }}" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{ url('/') }}" class="nav__link">
                        <i class="fa-solid fa-house nav__icon"></i>
                        <span class="nav__name">Accueil</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ url('/Reservation') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Réservation</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ url('/About') }}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{ url('/Contact') }}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
                        <span class="nav__name">Nous contacter</span>
                    </a>
                </li>
                <a href="{{ url('/Account') }}" class="nav__link">
                <i class="fa-solid fa-right-to-bracket nav__icon"></i>
                <button class="btnInUp" >Connexion / S'inscrire</button>
                </a>
            </ul>
        </div>
        <img src="./img/perfil.png" alt="" class="nav__img">
    </nav>
</header>
<section class="LoginAdmin">
<form action="{{ route('admin') }}" class="sign-in-form" method="post">
        @csrf
        <h2 class="title">Connexion</h2>
        <div class="input-field" id="Identifiant">
            <i class="fas fa-user"></i>
            <input type="email" placeholder="Email" name="InEmaill" required/>
        </div>
        <div class="input-field" id="PassAdmin">
            <i class="fas fa-lock"></i>
            <i class="far fa-eye" id="togglePassword" onclick="toggleSignin()"></i>
            <input type="password" placeholder="Mot de passe" id="passw" name="Passwordd" required />
        </div>
        <input type="submit" value="Se connecter" class="btn solid"  name="SignIn"/>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
</section>
<footer class="Footer">
    <div class="FooterConte">
        <div class="Col">
            <span><a class="Logo" href="{{ url('/') }}">IHGEZ<a></span>
            <div class="ContentFooter">
                <p>IHGEZ® est l’un des fournisseurs d’hébergements leaders dans le monde, offrant des services de réservation par l’intermédiaire de son propre réseau de sites Web.</p>
                <div class="footer-SocialMedia">
                    <a href=""><i class="fab fa-facebook"></i></a>
                    <a href=""><i class="fab fa-whatsapp"></i></a>
                    <a href=""><i class="fab fa-twitter"></i></a>
                    <a href=""><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <div class="Col">
            <span class="Heading-Footer">Liens</span>
            <div class="ContentFooter">
                <p><a href="{{ url('/') }}" class="text-reset">Accueil</a></p>
                <p><a href="{{ url('/Hotels') }}" class="text-reset">Hôtels</a></p>
                <p><a href="{{ url('/About') }}" class="text-reset">A propos</a></p>
                <p><a href="{{ url('/Contact') }}" class="text-reset">Nous contacter</a></p>
            </div>
        </div>
        <div class="Col">
            <span class="Heading-Footer">Contact</span>
            <div class="ContentFooter">
                <p><i class="fas fa-map-marker-alt me-3"></i> Avenue Lahboul, Bab Tizimi Sghir MEKNES</p>
                <p><i class="fas fa-phone me-3"></i> +212 5 35 53 35 91</p>
                <p><i class="fas fa-envelope me-3"></i>contact.istag@gmail.com</p>
            </div>
        </div>
    </div>
    <div class="Copyright">
        <div id="copyright">
            <a class="footer-link" href="#">IHGEZ &nbsp; </a> ©  All rights reserved.
        </div>
        <div id="developeurs">Développé par &nbsp;<a class="footer-link" href="#">Ashraf Bourish</a>
        </div>
    </div>
</footer>
</body>
</html>
