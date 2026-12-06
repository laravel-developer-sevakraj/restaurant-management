<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\ContactsController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\OrderController;


Route::get('/menu', [HomeController::class, 'menu']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/chefs', [HomeController::class, 'chefs']);
Route::get('/reservation', [HomeController::class, 'reservation']);
Route::get('/reviews', [HomeController::class, 'reviews']);
Route::get('/contact', [HomeController::class, 'contact']);

  
// ...  admin ke layout ke routes hai..



/*

=========================
Admin Authentication
=========================
*/

// Login page
// Admin Login Routes

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/* admin login end code.. */

//...end....



//... order

Route::get('/order', [orderController::class, 'order'])->name('order');

 Route::post('/order', [orderController::class, 'store'])
->name('order.store');

Route::get('/admin/orders', [OrderController::class, 'index'])
     ->name('admin.orders.index');



// order end..

//...contact...


Route::post('/contact/store', [HomeController::class, 'store'])
    ->name('contact.store');

Route::middleware('auth:admin')->prefix('admin')->group(function () {

    Route::get('/index', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::get('/contacts', [ContactsController::class, 'index'])
        ->name('admin.contacts.index');
        Route::get('/reservations', [ReservationController::class, 'index'])
    ->name('admin.reservations.index');

});

// dashboard data count //

Route::get('/index', [AdminController::class, 'index'])
    ->name('admin.index');
  

Route::post('/reservation/store', [ReservationController::class, 'store'])
    ->name('reservation.store');




