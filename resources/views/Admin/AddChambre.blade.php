<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/Favicon/Room.png') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleAddChambre.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Ajouter une chambre</title> 
</head>
<body>
<script src="{{ asset('js/sweetalert.js') }}"></script>

@if(session('SendSucces') && session('SendSucces') != "")
    <script>swal('{{ session('SendSucces') }}', '', 'success');</script>
    @php
        session()->forget('SendSucces');
    @endphp
@endif
<nav>
    <div class="logo-name">
        <div class="logo-image">
            <!-- Logo de votre application -->
        </div>
        <span class="logo_name">IHGEZ</span>
    </div>

    <div class="menu-items">
        <ul class="nav-links">
            <li>
                <a href="{{ route('dashboard') }}">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ url('/addHotels') }}">
                    <i class="uil uil-building"></i>
                    <span class="link-name">Ajouter un hôtel</span>
                </a>
            </li>
            <li>
                <a href="">
                    <i class="uil uil-bed-double"></i>
                    <span class="link-name">Ajouter une chambre</span>
                </a>
            </li>
            <li>
                <a href="{{ route('reservationss') }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="link-name">Liste de réservation</span>
                </a>
            </li>
            <li>
                <a href="{{ route('messages') }}">
                    <i class="uil uil-envelope"></i>
                    <span class="link-name">Messages</span>
                    <span class="Count" id="Count">{{ \App\Models\Reservation::where('Statut', 0)->count() }}</span>
                </a>
            </li>
            
        </ul>
        
        <ul class="logout-mode">
            <li>
                <a href="">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Se déconnecter</span>
                </a>
            </li>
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
                <input type="text" placeholder="Search here...">
            </div>
            
            <img src="images/profile.jpg" alt="">
        </div>
        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-bed-double"></i>  
                    <span class="text">Ajouter un Chambre</span>
                </div>
                <div class="AddChambre">
                <form action="{{ route('saveChambre') }}" enctype="multipart/form-data" method="post" name="formHotel" id="AddChambre">
                        @csrf
                        <div class="content-hotel">
                            <div class="row IdPrix">
                                <span id="IdChambre">
                                    <input type="text" name="idChambre" class="input" placeholder="Id Chambre (53)">
                                </span>
                                <span id="Prix">
                                    <input type="text" name="PrixChambre" class="input" placeholder="Prix Chambre (600 DH)">
                                </span>
                            </div>
                            <div class="row TypeHotel">
                                <span class="Type">
                                    <select name="TypeChambre" class="input">
                                        <option value="0" hidden>Type Chambre</option>
                                        <option value="1">Simple</option>
                                        <option value="2">Double</option>
                                        <option value="3">Triple</option>
                                        <option value="4">Quadruple</option>
                                    </select>
                                </span>
                                <span class="Hotel">
                                    <select name="Hotel" class="input">
                                        <option value="0" hidden>Hotel</option>
                                        @foreach($hotels as $hotel)
                                            <option value="{{ $hotel->idHotel }}">{{ $hotel->NomHotel }}</option>
                                        @endforeach
                                    </select>
                                </span>
                            </div>
                            <div class="row">
                                <span class="Televesion">
                                    <select name="Television" class="input">
                                        <option value="0" hidden>Télévision</option>
                                        <option value="1">Oui</option>
                                        <option value="2">Non</option>
                                    </select>
                                </span>
                                <span class="Terrasse">
                                    <select name="Terrasse" class="input">
                                        <option value="0" hidden>Terrasse</option>
                                        <option value="1">Oui</option>
                                        <option value="2">Non</option>
                                    </select>
                                </span>
                            </div>

                            <div class="row Photo">
                            <span id="Espace">
                                    <input type="text" name="Espace" class="input" placeholder="Espace (m)">
                                </span>
                                <span class="imgHotel">
                                    <select name="Lit" id="Lit" class="input">
                                        <option value="0" hidden>Lit</option>
                                        <option value="1">1 Lit Double</option>
                                        <option value="2">2 Lits Doubles</option>
                                        <option value="3">1 Lit Simple</option>
                                        <option value="4">2 Lits Simples</option>
                                        <option value="5">3 Lits Simples</option>
                                    </select>
                                    <label for="inputTag" id="btn-upload"><i class="fa-solid fa-cloud-arrow-up"></i> Choisir des photos</label>
                                    <input type="file" name="imagechambre" class="file input" id="inputTag" accept="image/png, image/jpg, image/gif, image/jpeg">
                                </span>
                            </div>
                            <div class="row button">
                                <span id="btnMedia">
                                    <input type="submit" name="Ajouter" value="Ajouter" class="btn-ValRes">
                                    <input type='reset' name="res" value="Effacer" class="btn-ValRes">
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Scripts JavaScript -->
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script>
        $(document).ready(function(){
            $("#notification").on("click", function(){
                $.ajax({
                    url:"{{ url('ReadNotification') }}",
                });
            })
        })
    </script>
</body>
</html>
