<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProvaController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function provaFunction()
    {
        return view('welcome');
    }

    public function provaData(Request $request)
    {
        return 'Dati ricevuti: ' . $request->input('data');
    }
    public function about()
    {
        return view('about');
    }
}
