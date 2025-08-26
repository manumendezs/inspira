<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('inicio');
    }

    public function login()
    {
        return view('entrar');
    }

    public function cadastrar()
    {
        return view('criar_conta');
    }
}
