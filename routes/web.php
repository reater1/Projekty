<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// Strona główna
Route::get('/', function () {
    return view('home');
});

// Cennik
Route::get('/cennik', function () {
    return view('cennik');
});

// Formularz kontaktowy (wysyłka maila)
Route::post('/kontakt', [ContactController::class, 'send'])->name('kontakt.wyslij');
use Illuminate\Support\Facades\Mail;

Route::get('/test-mail', function () {
    Mail::raw('Test wiadomości z Laravela', function ($mail) {
        $mail->to('kacper.fluda@wp.pl')->subject('Test Mail');
    });
    return 'OK, wysłano (sprawdź skrzynkę / spam).';
});
