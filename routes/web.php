<?php

use Illuminate\Support\Facades\Route;
use App\Services\UserService;
use App\Services\ConferenceService;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Quick check: middleware sets a user for each role and shares it
Route::get('/whoami-client', function (UserService $users) {
    return $users->find((int) session('current_user_id'));
})->middleware('fake:client');

Route::get('/whoami-employee', function (UserService $users) {
    return $users->find((int) session('current_user_id'));
})->middleware('fake:employee');

Route::get('/whoami-admin', function (UserService $users) {
    return $users->find((int) session('current_user_id'));
})->middleware('fake:admin');
