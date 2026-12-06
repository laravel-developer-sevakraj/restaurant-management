<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\orderController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\ContactsController;
use App\Http\Controllers\ReservationController;


Route::get('/menu', [HomeController::class, 'menu']);
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/chefs', [HomeController::class, 'chefs']);
Route::get('/reservation', [HomeController::class, 'reservation']);
Route::get('/reviews', [HomeController::class, 'reviews']);
Route::get('/contact', [HomeController::class, 'contact']);
Route::get('/admin/index', [AdminController::class, 'index'])
 ->name('admin.index');
 Route::get('/admin/login', [AdminController::class, 'login'])
 ->name('admin.login');
  
// ...  admin ke layout ke routes hai..



/*

=========================
Admin Authentication
=========================
*/

// Login page
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

// Login submit
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

// Logout
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/* admin login end code.. */

//...end....

// Data show ..

Route::post('/admin/contacts', [ContactsController::class, 'index'])
    ->name('admin.contacts.index');


// Data show end..


//... order

Route::get('/order', [orderController::class, 'order'])->name('order');

 Route::post('/order', [orderController::class, 'store'])
->name('order.store');


// order end..

//...contact...


Route::post('/contact/store', [HomeController::class, 'store'])
    ->name('contact.store');

    // .. contact .. code end.. //


    // Show All Contacts....



// Route::get('/admin/contacts', [ContactsController::class, 'index'])
//     ->name('admin.contacts.index');

// Edit Contact
Route::get('/admin/contacts/{id}/edit', [ContactController::class, 'editContact'])
    ->name('admin.contacts.edit');

// Update Contact
Route::put('/admin/contacts/{id}', [ContactController::class, 'updateContact'])
    ->name('admin.contacts.update');

// Delete Contact
Route::delete('/admin/contacts/{id}', [ContactController::class, 'deleteContact'])
    ->name('admin.contacts.delete');



  

Route::post('/reservation/store', [ReservationController::class, 'store'])
    ->name('reservation.store');




