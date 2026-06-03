<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<script src="{{ asset('js/sweetalert.js') }}"></script>

@if(session('SendSucces') && session('SendSucces') != "")
    <script>swal('{{ session('SendSucces') }}', '', 'success');</script>
    @php
        session()->forget('SendSucces');
    @endphp
@endif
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
        <img src="{{ asset('images/img/perfil.png') }}" alt="" class="nav__img">
    </nav>
</header>
@csrf

<section class="Reservation">
    <form action="{{ route('searchh') }}" method="post" class="form-reservation">
        @csrf
        <div class="Reservation-etap">
            <div class="etape1 etape">
                <i class="fa-solid fa-1"></i><span>Votre Selection</span>
            </div>
            <div class="content">
                <div class="SelectHotel">
                    <label for="Hotels">Selectioner Hotels</label>
                    <select name="Hotels" id="Hotels" onchange="this.form.submit()">
                        @foreach($hotels as $hotel)
                            <option value="{{ $hotel->idHotel }}" {{ $selectedHotel && $selectedHotel->idHotel == $hotel->idHotel ? 'selected' : '' }}>
                                {{ $hotel->NomHotel }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if(isset($selectedHotel))
                    <div class="Hotel">
                        <div class="img-hotel">
                            <img src="{{ asset('images/uploads/' . $selectedHotel->ImageHotel) }}" alt="">
                        </div>
                        <div class="info-hotel">
                            <div id="Name">{{ $selectedHotel->NomHotel }}</div>
                            <div id="Etoiles">
                                @for($i = 1; $i <= $selectedHotel->NbrEtoile; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                            <div id="location">
                                <i class="fa-solid fa-flag"></i><span id="ville">{{ $selectedHotel->VilleHotel }}</span>
                                <i class="fa-solid fa-earth-africa"></i><span id="pays">{{ $selectedHotel->PaysHotel }}</span>
                            </div>
                            <div id="reception">
                                <i class="fa-solid fa-clock-rotate-left"></i><span>Réception ouverte 24h/24</span>
                            </div>
                            <div class="Evaluation">
                                <span id="Evaluation">8.6</span><span>expériences vécues</span>
                            </div>
                        </div>
                    </div>
                @endif
            </form>
            <form action="{{ route('storee') }}" method="post" class="form-reservation">
                        @csrf
                <div class="Chambre-reservee">
                    <div class="Date-Sejour">
                        <span class="Date-Arrivee">
                            <label>Date Départ</label>
                            <input type="date" name="DateArrivee" id="DateArrivee" value="{{ old('DateArrivee') }}">
                        </span>
                        <span class="Date-Depart">
                            <label>Date Arrivée</label>
                            <input type="date" name="DateDepart" id="DateDepart" value="{{ old('DateDepart') }}">
                        </span>
                        <span class="Duree-Total">
                            <label>Durée totale du séjour : {{ old('TotalSejour') }} nuits</label>
                            <input type="text" name="DureeJoure" id="DureeJoure" readonly>
                        </span>
                        <span class="btn-search">
                            <button type="submit" name="search">Recherche</button>
                        </span>
                    </div>
                    <div class="Chambre-Select">
                        <div id="Disponibilite"><i class="fa-solid fa-caret-right"></i><h3>Disponibilité</h3></div>
                        
                        
                        @if(isset($chambres))
                            <table id='table' style="display: none;">
                                <tr>
                                    <th>Type de logement</th>
                                    <th>Pour</th>
                                    <th id='Prix'>Tarif pour {{ old('TotalSejour') }} nuits</th>
                                    <th>Sélectionner le Chambre</th>
                                </tr>
                                @foreach($chambres as $chambre)
                                    <tr>
                                        <td class='information-chambre'>
                                            <span class='img-Chambre'>
                                                <img src="{{ asset('images/uploads/' . $chambre->imageChambre) }}" alt="">
                                            </span>
                                            <span class='info-chambre'>
                                                @if($chambre->typeChambre == 1)
                                                    <div>Chambre Simple</div>
                                                @elseif($chambre->typeChambre == 2)
                                                    <div>Chambre Double</div>
                                                @elseif($chambre->typeChambre == 3)
                                                    <div>Chambre Triple</div>
                                                @elseif($chambre->typeChambre == 4)
                                                    <div>Chambre Quadruple</div>
                                                @endif
                                                @if($chambre->Lit == 1)
                                                    <div>1 Lit Double</div>
                                                @elseif($chambre->Lit == 2)
                                                    <div>2 Lits Doubles</div>
                                                @elseif($chambre->Lit == 3)
                                                    <div>1 Lit Simple</div>
                                                @endif
                                                <span class="icons">
                                        <svg class="bk-icon -streamline-room_size" height="16" width="16" viewBox="0 0 24 24" role="presentation" aria-hidden="true" focusable="false"><path d="M3.75 23.25V7.5a.75.75 0 0 0-1.5 0v15.75a.75.75 0 0 0 1.5 0zM.22 21.53l2.25 2.25a.75.75 0 0 0 1.06 0l2.25-2.25a.75.75 0 1 0-1.06-1.06l-2.25 2.25h1.06l-2.25-2.25a.75.75 0 0 0-1.06 1.06zM5.78 9.22L3.53 6.97a.75.75 0 0 0-1.06 0L.22 9.22a.75.75 0 1 0 1.06 1.06l2.25-2.25H2.47l2.25 2.25a.75.75 0 1 0 1.06-1.06zM7.5 3.75h15.75a.75.75 0 0 0 0-1.5H7.5a.75.75 0 0 0 0 1.5zM9.22.22L6.97 2.47a.75.75 0 0 0 0 1.06l2.25 2.25a.75.75 0 1 0 1.06-1.06L8.03 2.47v1.06l2.25-2.25A.75.75 0 1 0 9.22.22zm12.31 5.56l2.25-2.25a.75.75 0 0 0 0-1.06L21.53.22a.75.75 0 1 0-1.06 1.06l2.25 2.25V2.47l-2.25 2.25a.75.75 0 0 0 1.06 1.06zM10.5 13.05v7.2a2.25 2.25 0 0 0 2.25 2.25h6A2.25 2.25 0 0 0 21 20.25v-7.2a.75.75 0 0 0-1.5 0v7.2a.75.75 0 0 1-.75.75h-6a.75.75 0 0 1-.75-.75v-7.2a.75.75 0 0 0-1.5 0zm13.252 2.143l-6.497-5.85a2.25 2.25 0 0 0-3.01 0l-6.497 5.85a.75.75 0 0 0 1.004 1.114l6.497-5.85a.75.75 0 0 1 1.002 0l6.497 5.85a.75.75 0 0 0 1.004-1.114z"></path></svg>
                                            </span>
                                            
                                            <span class='info-special'>{{ $chambre->Espace}}m²
                                                <span class="icons">                          
                                                    <svg class="bk-icon -streamline-tv_flat_screen" height="16" width="16" viewBox="0 0 24 24" role="presentation" aria-hidden="true" focusable="false"><path d="M22.5 10.375v6.5a.25.25 0 0 1-.25.25H1.75a.25.25 0 0 1-.25-.25v-13a.25.25 0 0 1 .25-.25h20.5a.25.25 0 0 1 .25.25v6.5zm1.5 0v-6.5a1.75 1.75 0 0 0-1.75-1.75H1.75A1.75 1.75 0 0 0 0 3.875v13c0 .966.784 1.75 1.75 1.75h20.5a1.75 1.75 0 0 0 1.75-1.75v-6.5zm-16.5 12h9a.75.75 0 0 0 0-1.5h-9a.75.75 0 0 0 0 1.5zm3.75-4.5v3.75a.75.75 0 0 0 1.5 0v-3.75a.75.75 0 0 0-1.5 0z"></path></svg>
                                                @if($chambre->Television == 1)
                                                <span class='info-special'>Télévision à écran plat</span>
                                                @endif
                                                <span class="icons">
                                    <svg class="bk-icon -streamline-resort" height="16" width="16" viewBox="0 0 24 24" role="presentation" aria-hidden="true" focusable="false"><path d="M.768 11.413l1.5 6.75a.75.75 0 0 0 1.464-.326l-1.5-6.75a.75.75 0 0 0-1.464.326zM2.22 23.456l1.5-5.25L3 18.75h3a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 0 1.5 0V19.5A2.25 2.25 0 0 0 6 17.25H3a.75.75 0 0 0-.721.544l-1.5 5.25a.75.75 0 1 0 1.442.412zm19.547-12.369l-1.5 6.75a.75.75 0 1 0 1.464.326l1.5-6.75a.75.75 0 1 0-1.464-.326zm1.453 11.957l-1.5-5.25A.75.75 0 0 0 21 17.25h-3a2.25 2.25 0 0 0-2.25 2.25v3.75a.75.75 0 0 0 1.5 0V19.5a.75.75 0 0 1 .75-.75h3l-.721-.544 1.5 5.25a.75.75 0 1 0 1.442-.412zM11.25 6.75v16.5a.75.75 0 0 0 1.5 0V6.75a.75.75 0 0 0-1.5 0zm-4.5 7.5h10.5a.75.75 0 0 0 0-1.5H6.75a.75.75 0 0 0 0 1.5zM1.5 6l10.064-4.37c.297-.161.575-.161.803-.033l10.178 4.425L22.5 6H1.5zm0 1.5h21a1.5 1.5 0 0 0 .689-2.832L13.034.255c-.616-.35-1.452-.35-2.136.034L.858 4.646c-.544.28-.856.792-.857 1.352A1.5 1.5 0 0 0 1.499 7.5z"></path></svg>
                                    </span>
                                            @if($chambre->Terrasse==1)
                                            <span class='info-special'>Terrass</span>
                                            @endif
                                                </span>

                                            </span>
                                        </td>
                                        <td class='Pour-Quoi'>
                                            @if($chambre->Lit==1)
                                            <i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i>
                                            @elseif($chambre->Lit==2)
                                            <div><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i></div>
                                            @elseif($chambre->Lit==3)
                                            <div><i class='fa-solid fa-user'></i></div>
                                            @elseif($chambre->Lit==4)
                                            <div><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i></div>
                                            @elseif($chambre->Lit==5)
                                            <div><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i><i class='fa-solid fa-user'></i></div>
                                            @endif
                                        </td>
                                        <td class='Prix'>
                                            <div>{{$chambre->prixChambre}} DH Par Joure </div>
                                            <div>20% TVA</div>
                                            <div>Montant Total {{$chambre->prixChambre}}</div>
                                        </td>
                                        <td class='select-Chambre'>
                                        <div class='btnselect'>
                                        <label for='select' id='label'>Sélectionner</label>
                                            <input type="radio" name="selectionChambre" id="{{ $chambre->idChambre }}" value="{{ $chambre->idChambre }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    
</section>


<div class="Reservation-etap">
            <div class="etape2 etape">
                <i class="fa-solid fa-2"></i><span>Vos informations</span>
            </div>
            <div class="content PesoInfo">
                <div class="row">
                    <span class="Name">
                        <input type="text" name="NomPrenom" placeholder="Nom et Prénom">
                    </span>
                    <span class="CIN">
                        <input type="text" name="CIN" placeholder="CIN">
                    </span>
                    <span class="Phone">
                        <input type="text" name="Phone" placeholder="Numéro de téléphone">
                    </span>
                </div>
                <div class="row">
                    <span class="Pays">
                        <input type="text" name="Pays" placeholder="Pays">
                    </span>
                    <span class="Ville">
                        <input type="text" name="Ville" placeholder="Ville">
                    </span>
                    <span class="Email">
                        <input type="email" name="Email" placeholder="Email">
                    </span>
                </div>
            </div>
        </div>
    <div class="Reservation-etap">
            <div class="etape3 etape">
                <i class="fa-solid fa-3"></i><span>Dernière étape</span>
            </div>
            <div class="content Carte">
                <div class="select-payer">
                    <div class="heading">Quand souhaitez-vous payer?</div>
                    <div class="sur-place">
                        <input type="radio" name="Payer" id="Place" value="Place" checked><label for="Place"> Payez sur place </label>
                    </div>
                    <div class="carte-bancer">
                        <input type="radio" name="Payer" id="Now" value="Now"><label for="Now"> Payer maintenant </label>
                    </div>
                </div>
                <div class="info-carte-bancer">
                    <div class="img-cart">
                        <img src="./images/img/Visa.png" alt="">
                        <img src="./images/img/MasterCard.png" alt="">
                        <img src="./images/img/Discover.png" alt="">
                        <img src="./images/img/AmericanExpress.png" alt="">
                    </div>
                    <div class="Carte-Bancer">
                        <label>Nom du titulaire de la carte</label>
                        <input type="text" name="NameCarteBancer" placeholder="True Name">
                    </div>
                    <div class="Carte-Bancer">
                        <label>Numéro de carte</label>
                        <input type="text" name="NumCarteBancer" placeholder="1234 5678 9123 4567">
                    </div>
                    <div class="Carte-Bancer etap3">
                        <span class="row-cart">
                            <label class="namelabel">Date d'expiration</label>
                            <input type="text" name="DateCarteBancer" placeholder="MM/AA">
                        </span>
                        <span class="row-cart">
                            <label class="namelabel">CVC</label>
                            <input type="text" name="CVCCarteBancer" placeholder="123">
                        </span>


                    </div>
                </div>
            </div>
        </div>
        <div class="btn-reservation">
        <button type="submit" name="Reserver">Finaliser la réservation</button>
        </div>
        </form>

        <script>
    $(document).ready(function(){
        // When the "Recherche" button is clicked
        $('button[name="search"]').click(function(e){
            e.preventDefault(); // Prevent the default form submission behavior

            // Show the table and chambre images
            $('#table').show();
            $('.img-Chambre').show();
        });
    });
</script>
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
</body>
</html>
