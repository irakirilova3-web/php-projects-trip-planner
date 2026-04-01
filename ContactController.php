<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller{
    public function index(){
        return view('contact');
    }

    public function submit(Request $request){
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'sujet' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        // Envoyer un email à l'administrateur du site avec les détails du message de contact, on peut tester avec un vrai mail
        // on peut utiliser une classe Mailable pour formater l'email
        Mail::to('tripplanner@gmail.com')->send(new ContactMessage($request->all()));

        return back()->with('success', 'Votre message a été envoyé avec succès!');
    }
}