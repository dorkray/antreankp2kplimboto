<?php

namespace App\Http\Controllers;

class ManajemenKontenController extends Controller
{
    public function index()
    {
        return view('pages.admin.manajemen-konten.index');
    }
}
