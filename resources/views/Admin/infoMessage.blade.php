<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="../img/Favicon/Message.png">
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleResAdmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleMorInformation.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="{{ asset('css/StyleModal.css') }}">
    <style>.dashboard .top .search-box{display: none;}</style>
    <title>Plus d'informations sur le message</title> 
</head>
<body>
<nav>
        <div class="logo-name">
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
                </a></li>
                
            </ul>

            <ul class="logout-mode">
                <li><a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="uil uil-signout"></i>
                    <span class="link-name">Se déconnecter</span>
                </a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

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
                <form action="{{ route('reservationss') }}" method="GET">
                    <input name="idSearche" type="text" placeholder="Rechercher une réservation par ID...">
                    <button type="submit" class="searche"><i class="fa-solid fa-angle-right"></i></button>
                </form>
            </div>
            
            <img src="{{ asset('images/profile.jpg') }}" alt="">
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-envelope"></i>
                    <span class="text">Plus d'informations sur le message</span>
                </div>
                <div class="More-Information">
                    <span class="row-msg">
                        <label class="NameLabel">Nom et Prénom</label>
                        <div class="Content">
                            <input type="text" name="NomPrenom" class="inputsMsg" value="{{ $message->NomPrenom }}" readonly>
                        </div>
                    </span>
                    <span class="row-msg">
                        <label class="NameLabel">Email</label>
                        <div class="Content">
                            <input type="text" name="Email" class="inputsMsg" value="{{ $message->Email }}" readonly>
                        </div>
                    </span>
                    <span class="row-msg">
                        <label class="NameLabel">Numéro de téléphone</label>
                        <div class="Content">
                            <input type="text" name="Number" class="inputsMsg" value="{{ $message->Phone }}" readonly>
                        </div>
                    </span>
                    <span class="row-msg">
                        <fieldset id="fieldset">
                            <legend id="msg">&nbsp;&nbsp;Message&nbsp;&nbsp;</legend>
                            <div class="Content">
                                <textarea readonly>{{ $message->Message }}</textarea>
                            </div>
                        </fieldset>
                    </span>
                </div>
            </div>
        </div>
    </section>
    
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/ScriptJQuery.js') }}"></script>
</body>
</html>
