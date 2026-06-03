<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/StyleDashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">
    <title>Dashboard</title>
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
                <input type="text" placeholder="Search here...">
            </div>
            
            <img src="{{ asset('images/profile.jpg') }}" alt="">
        </div>

        <div class="dash-content">
            <div class="overview">
                <div class="title">
                    <i class="uil uil-tachometer-fast-alt"></i>
                    <span class="text">Dashboard</span>
                </div>

                <div class="boxes">
                    <div class="box box1">
                        <i class="uil uil-users-alt"></i>
                        <span class="text">Clients</span>
                        <span class="number">{{ $clientsCount }}</span>
                    </div>
                    <div class="box box2">
                        <i class="uil uil-building"></i>
                        <span class="text">Hôtels</span>
                        <span class="number">{{ $hotelsCount }}</span>
                    </div>
                    <div class="box box3">
                        <i class="uil uil-bed-double"></i>
                        <span class="text">Chambres</span>
                        <span class="number">{{ $chambresCount }}</span>
                    </div>
                    <div class="box box4">
                        <i class="uil uil-envelope"></i>
                        <span class="text">Messages</span>
                        <span class="number">{{ $messagesCount }}</span>
                    </div>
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
