<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('img/Favicon/List.png') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/StyleResadmin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <link rel="stylesheet" href="{{ asset('css/StyleModal.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Liste de réservation</title> 
</head>
<body>
    <nav>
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
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="text">Liste de réservation</span>
                </div>
                <form action="{{ route('reservationss') }}" method="GET">
    <span class="Condition-btn">
        <div class="body-condition">
            <label>Statut réservation</label>
            <span id="defult" class="statut-span" hidden>
                <input type="radio" value="A" name="Statut" checked="checked" hidden>
            </span>
            <span id="Accepter" class="statut-span">
                <label>Accepter</label>
                <input type="radio" value="0" name="Statut">
            </span>
            <span id="Refuser" class="statut-span">
                <label>Refuser</label>
                <input type="radio" value="1" name="Statut">
            </span>
            <span id="Tout" class="statut-span">
                <label>Tout</label>
                <input type="radio" value="2" name="Statut">
            </span>
            <span id="btn-filtrer" class="statut-span">
                <button type="submit" name="filtrer">Filtrer</button>
            </span>
        </div>
    </span>
</form>

                <div class="Table-Reservation">
                    <table id="TableReservation">
                        <thead>
                            <tr>
                                <th>Id Reservation</th> 
                                <th>Nom et Prenom</th>
                                <th>Hotel</th>
                                <th>Chambre</th>
                                <th>Date Depart</th>
                                <th>Date fin</th>
                                <th colspan="3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
    @foreach($reservations as $reservation)
        <tr data-id="{{ $reservation->idReservation }}">
            <td>{{ $reservation->idReservation }}</td>
            <td>{{ $reservation->NomPrenom }}</td>
            <td>{{ $reservation->chambre->hotel->NomHotel }}</td>
            <td>{{ $reservation->idChambre }}</td>
            <td>{{ $reservation->dateDepart }}</td>
            <td>{{ $reservation->datefin }}</td>
            <td>
                <a href="javascript:void(0);" class="accept" class="xmark" data-id="{{ $reservation->idReservation }}" title="Accepter"><i class="fa-solid fa-check"></i></a>
                <a href="javascript:void(0);" class="refuse" class="check" data-id="{{ $reservation->idReservation }}" title="Refuser"><i class="fa-solid fa-xmark"></i></a>
                <a href="{{route('reservationDetail', $reservation->idReservation)}}" class="Action" id="modal">Détails</a>
            </td>
        </tr>
    @endforeach
</tbody>

                </div>
            </div>
        </div>
    </section>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/ScriptJQuery.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function() {
    $('.accept').on('click', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "/reservations/accept/" + id,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('tr[data-id="' + id + '"]').remove();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    });

    $('.refuse').on('click', function() {
        var id = $(this).data('id');
        $.ajax({
            url: "/reservations/refuse/" + id,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    $('tr[data-id="' + id + '"]').remove();
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    });
});
</script>


</body>
</html>
