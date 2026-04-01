<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccountController extends Controller{
    public function index(){
        return view('account');
    }
    
    public function account(){
        return view('account', [
            'title' => 'Mon compte'
        ]);
    }

}