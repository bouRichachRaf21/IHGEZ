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
    <link rel="stylesheet" href="{{ asset('css/StyleFooter.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styleslider.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleIndex.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleModal.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleResAdmin.css') }}">

    <link rel="icon" type="image/x-icon" href="./img/Favicon/Contact.png">
    <link rel="stylesheet" href="{{asset('css/StyleContact.css')}}">
    <link rel="stylesheet" href="{{ asset('css/StyleMorInformation.css') }}">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="{{ asset('js/Scripts.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/StyleReservation.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<header class="header" id="header">
    <nav class="nav container">
        <a href="" class="nav__logo">IHGEZ</a>
        <div class="nav__menu" id="nav-menu">
            <ul class="nav__list">
                <li class="nav__item">
                    <a href="{{route('homee')}}" class="nav__link">
                        <i class="fa-solid fa-message nav__icon"></i>
                        <span class="nav__name">Accueil</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('reservationn')}}" class="nav__link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">Réservation</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('aboutt')}}" class="nav__link active-link">
                        <i class="fa-solid fa-circle-exclamation nav__icon"></i>
                        <span class="nav__name">À Propos</span>
                    </a>
                </li>
                <li class="nav__item">
                    <a href="{{route('contactt')}}" class="nav__link">
                        <i class="fa-solid fa-house nav__icon active-link"></i>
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

<div class="dash-content">
            <div class="overview">
                
                <div class="More-Information">
                    <div class="btn">
                        <span class="btn-Download btn-reservation">
                            <div class="resdow-btn"><i class="fa-solid fa-file-arrow-down"></i><a href="">La fiche de réservation</a></div>
                        </span>
                    </div>
                    <div class="content">
                        <div class="LogoName">IHGEZ</div>
                        <div class="Num-Reservation">N° Réservation {{ $reservation->idReservation }}</div>
                        <fieldset>
                            <legend>Informations client</legend>
                            <div class="Row Name-Email">
                                <span class="Name"><label>Nom et Prénom : </label><span class="info">{{ $reservation->NomPrenom }}</span></span>
                                <span class="Email"><label>E-mail : </label><span class="info">{{ $reservation->Email }}</span></span>
                            </div>
                            <div class="Row Pays-Ville-Phone">
                                <span class="Pays"><label>Pays : </label><span class="info">{{ $reservation->Pays }}</span></span>
                                <span class="Ville"><label>Ville : </label><span class="info">{{ $reservation->Ville }}</span></span>
                                <span class="Phone"><label>Téléphone : </label><span class="info">{{ $reservation->Phone }}</span></span>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Informations de réservation</legend>
                            <div class="Row Hotel-Etoile-Pays">
                                <span class="Hotel"><label>Hotel : </label><span class="info">{{ $reservation->chambre->hotel->NomHotel }}</span></span>
                                <span class="Etoile"><span class="info">{{ $reservation->chambre->hotel->NbrEtoile }}</span><label> étoilé </label></span>
                                <span class="PaysHotel"><label>Pays de l'hôtel : </label><span class="info">{{ $reservation->chambre->hotel->PaysHotel }}</span></span>
                            </div>
                            <div class="Row Ville-Chambre-Type">
                                <span class="VilleHotel"><label>Ville de l'hôtel : </label><span class="info">{{ $reservation->chambre->hotel->VilleHotel }}</span></span>
                                <span class="Chambre"><label>N° Chambre : </label><span class="info">{{ $reservation->idChambre }}</span></span>
                                <span class="Type"><label>Type Chambre : </label><span class="info">
                                    @if($reservation->chambre->typeChambre == 1)
                                        Simple
                                    @elseif($reservation->chambre->typeChambre == 2)
                                        Double
                                    @elseif($reservation->chambre->typeChambre == 3)
                                        Triple
                                    @elseif($reservation->chambre->typeChambre == 4)
                                        Suite
                                    @endif
                                </span></span>
                            </div>
                            <div class="Row Price-Duration">
                                <span class="Price"><label>Prix HT : </label><span class="info">{{ $prixHT }} €</span></span>
                                <span class="PriceTTC"><label>Prix TTC : </label><span class="info">{{ $prixTTC }} €</span></span>
                                <span class="Duration"><label>Durée du séjour : </label><span class="info">{{ $totalSejour }} jours</span></span>
                            </div>
                        </fieldset>
                        <div class="StatutReservation">
                    <label>Statut de réservation : </label>
                        <span class="info">
                        @if($reservation->Statut == Null)
                        <span class='EnAttente'>En attente</span>
                         @elseif($reservation->Statut == 0)
                             <span class='Accepter'>Accepter</span>
                            @else
                 <span class='Refuser'>Refuser</span>
            @endif
            </span>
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
                <p><a href="{{ route('aboutt') }}" class="text-reset">A propos</a></p>
                <p><a href="{{ route('contacttt') }}" class="text-reset">Nous contacter</a></p>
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

</body>
</html>