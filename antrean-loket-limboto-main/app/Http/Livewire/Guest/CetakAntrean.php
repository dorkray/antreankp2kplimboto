<?php

namespace App\Http\Livewire\Guest;

use App\Models\Antrean;
use App\Models\Layanan;
use Livewire\Component;

class CetakAntrean extends Component
{
    public $no;

    public $sisa;

    public $kode;

    public $sisaAntrean;

    public $getLayanan;

    public function mount($antrean)
    {
        $getAntrean = Antrean::find($antrean);

        $cekLayanan = Layanan::where('nama_layanan', 'Layanan Mandiri')->first();

        $jumlahAntrean = Antrean::where('date', now()->format('Y-m-d'))->whereNot(function ($query) use ($cekLayanan) {
            $query->where('layanan_id', '=', $cekLayanan->id)
            ->where('status', '=', 'selesai')
            ->where('status', '=', 'skip');
        })->get();

        if ($getAntrean->no_urut < 10) {
            $this->no = '00'.$getAntrean->no_urut;
        } elseif ($getAntrean->no_urut < 100) {
            $this->no = '0'.$getAntrean->no_urut;
        } else {
            $this->no = $getAntrean->no_urut;
        }
        $this->kode = $getAntrean->hasLayanan->kode_layanan;

        $this->sisa = count($jumlahAntrean);
        $this->getLayanan = Layanan::where('nama_layanan', 'Layanan Mandiri')->first();
        $getLayanan = $this->getLayanan;
        $this->sisaAntrean = count(Antrean::where('date', now()->format('Y-m-d'))->where('status', 'belum dilayani')
        ->whereNot(function ($query) use ($getLayanan) {
            $query->where('layanan_id', '=', $getLayanan->id);
        })->get());
    }

    public function render()
    {
        return view('livewire.guest.cetak-antrean')->extends('layouts.cetak')->section('cetak');
    }
}
