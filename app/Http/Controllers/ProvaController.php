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
    public function esempio()
    {
        $items = ['Item 1', 'Item 2', 'Item 3'];
        $title = 'Esempio di blade';
        $numbers = [1, 2, 3, 4, 5];
        $emptyArray = [];
        $someValue = 'qualcosa';

        return view('example', compact('items', 'title', 'numbers', 'emptyArray', 'someValue'));
    }
}
