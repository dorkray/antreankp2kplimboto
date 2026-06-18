<?php

namespace App\Http\Controllers;

class ManajemenLoketController extends Controller
{
    public function index()
    {
        return view('pages.admin.manajemen-loket.index');
    }
}
