<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        // Prosta treść e-maila (na start)
        $body = "Nowa wiadomość ze strony:\n\n"
            . "Imię: {$data['name']}\n"
            . "E-mail: {$data['email']}\n\n"
            . "Treść:\n{$data['message']}";

        Mail::raw($body, function ($mail) {
            $mail->to('kacper.fluda@wp.pl') // <- tu wpisz odbiorcę
            ->subject('Zapytanie ze strony WWW');
        });

        return back()->with('success', 'Dziękujemy! Wiadomość została wysłana.');
    }
}
