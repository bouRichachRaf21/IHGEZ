<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChambreController;
use App\Http\Controllers\ListReservationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ClReservationController;
use App\Http\Controllers\ClHotelController;
use App\Http\Controllers\ClContactController;
use App\Http\Controllers\MesReservationController;
use App\Http\Controllers\PDFController;










// Routes de la page d'accueil et des pages statiques
Route::get('/', [HotelController::class, 'index'])->name('home');

Route::get('/about', [HotelController::class, 'about'])->name('about');
Route::get('/contact', [HotelController::class, 'contact'])->name('contact');

// Routes liées à l'utilisateur
Route::get('/account', [HotelController::class, 'account'])->name('account');


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('signin');

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('signup');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes de réservation
Route::get('/reservationR', [ReservationController::class, 'index'])->name('reservation');
Route::post('/reservations/search', [ReservationController::class, 'search'])->name('search');
Route::post('/reservations/store', [ReservationController::class, 'store'])->name('store');
Route::post('/reservations/store', [ReservationController::class, 'store'])->name('store');



// Routes pour afficher les détails de l'hôtel
//Route::get('/hotel/{idHotel}', [HotelController::class, 'show'])->name('hotel.show');
Route::get('/reservation/{idHotel}', [ReservationController::class, 'showReservationForm'])->name('reservationH');


Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store']);






    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/add-hotel', [DashboardController::class, 'createHotel'])->name('addHotel');
    Route::get('/add-room', [DashboardController::class, 'createRoom'])->name('addChambre');
    Route::get('/reservations', [DashboardController::class, 'listReservations'])->name('reservations');
    Route::get('/messages', [DashboardController::class, 'listMessages'])->name('messages');
    Route::get('/clients', [DashboardController::class, 'listClients'])->name('clients');




Route::get('/addChambre', [ChambreController::class, 'showAddChambreForm'])->name('addChambre');
Route::post('/addChambre', [ChambreController::class, 'addChambre'])->name('saveChambre');



Route::get('/addHotels', [HotelController::class, 'addHotelsPage'])->name('addHotelsPage');

// Route pour gérer l'ajout d'un hôtel
Route::post('/addHotels', [HotelController::class, 'addHotel'])->name('addHotel');





Route::post('/Listreservations', [ListReservationController::class, 'indexPost'])->name('reservationsP');
Route::get('/Listreservations', [ListReservationController::class, 'index'])->name('reservationss');

Route::get('/reservations/accept/{id}', [ListReservationController::class, 'accept']);
Route::get('/reservations/refuse/{id}', [ListReservationController::class, 'refuse']);

Route::get('reservation/detail/{id}', [ListReservationController::class,'reservationDetail' ])->name('reservationDetail');
Route::get('messages/count', [ListReservationController::class, 'getUnreadMessagesCount']);





Route::get('/messages', [MessageController::class, 'index'])->name('messages');

// Route for displaying a specific message based on its ID
Route::get('/messages/{id}', [MessageController::class, 'show'])->name('messages.show');







Route::post('/admin', [AdminController::class, 'login'])->name('admin');
Route::post('/loginA', [AdminController::class, 'loginI']);
Route::get('/AdminIHGEZ', function () {
    return view('Admin.AdminIHGEZ');
});
Route::post('/AdminIHGEZ', function () {
    return view('Admin.AdminIHGEZ');
});
Route::post('/logout', [AdminController::class, 'logout'])->name('logout');







Route::get('/mes', function(){
    return view('Client.Clabout');
});







Route::get('/reservationn', [ClReservationController::class, 'index'])->name('reservationn');
Route::post('/reservations/searche', [ClReservationController::class, 'search'])->name('searchh');
Route::post('/reservations/storee', [ClReservationController::class, 'store'])->name('storee');
Route::post('/reservations/storee', [ClReservationController::class, 'store'])->name('storee');
Route::get('/reservationn/{idHotel}', [ClReservationController::class, 'showReservationForm'])->name('reservationHH');





Route::get('/client', [ClHotelController::class, 'index'])->name('homee');
Route::get('/about/client', [ClHotelController::class, 'about'])->name('aboutt');
Route::get('/contact/client', [ClHotelController::class, 'contact'])->name('contactt');
Route::get('/addHotels/client', [ClHotelController::class, 'addHotelsPage'])->name('addHotelsPagee');
Route::post('/addHotels/client', [ClHotelController::class, 'addHotel'])->name('addHotell');



Route::post('/contact/client', [ClContactController::class, 'show']);
Route::post('/contacttt/client', [ClContactController::class, 'store'])->name('contacttt');
Route::get('/contacttt/client', [ClContactController::class, 'store'])->name('contacttt');





Route::middleware(['auth'])->group(function () {
Route::get('/reservation', [MesReservationController::class, 'index'])->name('reservation.index');
});
Route::get('/MoreInformation/{id}', [MesReservationController::class, 'reservationClDetail'])->name('moreinformation');


