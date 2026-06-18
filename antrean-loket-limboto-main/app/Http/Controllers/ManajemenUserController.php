<?php

namespace App\Http\Controllers;

class ManajemenUserController extends Controller
{
    public function index()
    {
        return view('pages.admin.manajemen-user.index');
    }
}
