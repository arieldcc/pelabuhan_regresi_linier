<?php

namespace App\Http\Controllers;

class PublicPageController extends Controller
{
    public function home()
    {
        return view('public.home');
    }

    public function profil()
    {
        return view('public.profil');
    }
}
