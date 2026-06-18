<?php

namespace App\Http\Controllers;

class TestStroke extends Controller
{
    public function index()
    {
        return view('cetak.test_view');
    }

    public function cetakInvoice()
    {
        return view('cetak.cetak_stroke');
    }

    public function home()
    {
        return view('home');
    }
}
