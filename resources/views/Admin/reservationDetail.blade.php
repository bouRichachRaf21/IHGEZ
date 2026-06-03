<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Details</title>
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleResAdmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleMorInformation.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="{{ asset('css/StyleModal.css') }}">
</head>
<body>
    <nav>
        <div class="logo-name">
            <div class="logo-image"></div>
            <span class="logo_name">IHGEZ</span>
        </div>
        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="{{ url('dashboard') }}">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a></li>
                <li><a href="{{ url('addHotels') }}">
                    <i class="uil uil-building"></i>
                    <span class="link-name">Ajouter un hôtel</span>
                </a></li>
                <li><a href="{{ url('addChambre') }}">
                    <i class="uil uil-bed-double"></i>
                    <span class="link-name">Ajouter une chambre</span>
                </a></li>
                <li><a href="{{ url('reservations') }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="link-name">Liste de réservation</span>
                </a></li>
                <li><a href="{{ url('messages') }}" id="notification">
                    <i class="uil uil-envelope"></i>
                    <span class="link-name">Messages</span>
                    <span class="Count" id="Count">{{ \App\Models\Reservation::where('Statut', 0)->count() }}</span>
                </a></li>
                
            </ul>
            <ul class="logout-mode">
                <li><a href="{{ url('logout') }}">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Se déconnecter</span>
                </a></li>
                <li class="mode">
                    <a href="#">
                        <i class="uil uil-moon"></i>
                        <span class="link-name">Mode sombre</span>
                    </a>
                    <div class="mode-toggle">
                        <span class="switch"></span>
                    </div>
                </li>
            </ul>
        </div>
    </nav>
    <section class="dashboard">
        <div class="top">
            <i class="uil uil-bars sidebar-toggle"></i>
            <div class="search-box">
                <i class="uil uil-search"></i>
                <form action="" method="post" enctype="multipart/form-data">
                    <input name="idSearche" type="text" placeholder="Recherche d'un client par identité...">
                    <button type="submit" class="searche" name="Searche"><i class="fa-solid fa-angle-right"></i></button>
                </form>
            </div>
            <img src="{{ asset('images/profile.jpg') }}" alt="">
        </div>
        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="text">Plus d'informations sur la réservation</span>
                </div>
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
                    <label>Statut de réservation: </label>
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
            </div>
        </div>
    </section>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
