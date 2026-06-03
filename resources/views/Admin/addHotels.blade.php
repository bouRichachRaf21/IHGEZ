<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/Favicon/Hotel.png') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleAddHotels.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Ajouter un hôtel</title> 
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
               <!-- <img src="{{ asset('images/logo.png') }}" alt="">-->
            </div>

            <span class="logo_name">IHGEZ</span>
        </div>

        <div class="menu-items">
            <ul class="nav-links">
                <li><a href="{{ route('dashboard') }}">
                    <i class="uil uil-estate"></i>
                    <span class="link-name">Dashboard</span>
                </a></li>
                <li><a href="{{ route('addHotel') }}">
                <i class="uil uil-building"></i>
                    <span class="link-name">Ajouter un hôtel</span>
                </a></li>
                <li><a href="{{ route('addChambre') }}">
                <i class="uil uil-bed-double"></i>
                    <span class="link-name">Ajouter une chambre</span>
                </a></li>
                <li><a href="{{ route('reservationss') }}">
                <i class="fa-solid fa-clipboard-check"></i>
                    <span class="link-name">Liste de réservation</span>
                </a></li>
                <li><a href="{{ route('messages') }}" id="notification">
                <i class="uil uil-envelope"></i>
                    <span class="link-name">Messages</span>
                    <span class="Count" id="Count">{{ \App\Models\Reservation::where('Statut', 0)->count() }}</span>
                    
                
                    </span>
                </a></li>
                
            </ul>
            
            <ul class="logout-mode">
                <li><a href="{{ route('logout') }}">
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
                <input type="text" placeholder="Search here...">
            </div>
            
            <img src="{{ asset('images/profile.jpg') }}" alt="">
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-building"></i>    
                    <span class="text">Ajouter un hôtel</span>
                </div>
                <div class="AddHotels">
                    <form action="{{ url('/addHotels') }}" method="post" enctype="multipart/form-data" name="formHotel" id="AddHotels">
                        @csrf
                        <div class="content-hotel">
                            <div class="row IdNom">
                                <span id="Idhotel">
                                    <input type="text" name="idHotel" class="input" placeholder="Id Hotel (146)">
                                </span>
                                <span id="nomHotels">
                                    <input type="text" name="NomHotel" class="input" placeholder="Nom d'hotel (Beathoven)">
                                </span>
                            </div>
                            <div class="row NbrPays">
                                <span class="NbrEtoile">
                                    <select name="NbrEtoile" class="input">
                                        <option value="0" hidden>Nombre d'etoiles</option>
                                        <option value="1">★</option>
                                        <option value="2">★★</option>
                                        <option value="3">★★★</option>
                                        <option value="4">★★★★</option>
                                        <option value="5">★★★★★</option>
                                    </select>
                                </span>
                                <span class="PaysHotels">
                                    <input type="text" name="PaysHotel" class="input" placeholder="Pays d'hotel (Spain)">
                                </span>
                            </div>
                            <div class="row villePhoto">
                                <span class="Ville">
                                    <input type="text" name="VilleHotel" class="input" placeholder="Ville d'hotel (Barcelona)">
                                </span>
                                <span class="imgHotel">
                                    <label for="inputTag" id="btn-upload"><i class="fa-solid fa-cloud-arrow-up"></i> Choisir des photos</label>
                                    <input type="file" name="imagehotel" class="file input" id="inputTag" accept="image/png, image/jpg, image/gif, image/jpeg">
                                </span>
                            </div>
                            <div class="row button">
                                <span id="btnMedia">
                                    <input type="submit" name="Ajouter" value="Ajouter" class="btn-ValRes">
                                    <input type='reset' value="Effacer" class="btn-ValRes">
                                </span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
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
