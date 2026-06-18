<?php

namespace App\Http\Controllers;

class HomeScreenController extends Controller
{
    public function index()
    {
        return view('pages.guest.home-screen.index');
    }
}
