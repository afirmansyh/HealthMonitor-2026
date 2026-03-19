<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KontenController extends Controller
{
    public function bmi()
    {
        return view('menu.bmi');
    }

    public function kebair()
    {
        return view('menu.kebair');
    }

    public function tekdarah()
    {
        return view('menu.tekdarah');
    }

    public function kolesterol()
    {
        return view('menu.kolesterol');
    }
}
