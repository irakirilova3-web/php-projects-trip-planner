<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller{
      /*public function index(){
            return view('home');
      }*/
      public function welcome(){
            return view('welcome');
      }
      
      /**
       * Affiche la liste des voyages.
       */
      public function index(){
            // On charge les relations utiles pour afficher les photos sur l'accueil.
            $trips = \App\Models\Trip::with(['destinations.accommodations'])
                  ->latest()
                  ->take(3)
                  ->get();
            return view('home', ['trips' => $trips]);
      }
}