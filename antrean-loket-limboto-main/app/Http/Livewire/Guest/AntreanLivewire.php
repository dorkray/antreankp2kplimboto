<?php

namespace App\Http\Livewire\Guest;

use App\Models\Antrean;
use App\Models\Layanan;
use Livewire\Component;

class AntreanLivewire extends Component
{
    public $getLayananData;

    public $nama;

    public $niknpwp;

    public $notelpon;

    public $jenislayanan;

    public $getAntreanId;

    public $url;

    protected $rules = [
        'nama' => 'required',
        'niknpwp' => 'required|digits_between:15,16',
        'notelpon' => 'required|digits_between:9,14',
        'jenislayanan' => 'required',
    ];

    protected $messages = [
        'nama.required' => 'Silahkan Masukkan Nama Lengkap Anda!',
        'niknpwp.required' => 'Silahkan Masukkan Nomor NIK Atau NPWP Anda!',
        'digits_between' => 'Masukkan Data Dengan Benar!',
        'notelpon.required' => 'Silahkan Masukkan Nomor Handphone Anda!',
        'jenislayanan' => 'Silahkan Pilih Salah Satu Jenis Layanan!',
    ];

    public function mount()
    {
        $this->url = route('guest.cetak');
        $this->getLayananData = Layanan::all(); // Ambil Data Layanan Yang Ada
    }

    public function render()
    {
        return view('livewire.guest.antrean-livewire')->extends('layouts.guest')->section('content');
    }

    public function store()
    {
        $cekLayanan = $this->getLayananData->where('nama_layanan', 'Layanan Mandiri')->first();

        $validasi = $this->validate();

        // Cek Jenis Layanan
        if ($this->jenislayanan == $cekLayanan->id) {
            $insertLayananMandiri = Antrean::create([
                'nama' => $this->nama,
                'nik_atau_npwp' => $this->niknpwp,
                'no_telpon' => $this->notelpon,
                'date' => now(),
                'time' => now(),
                'status' => 'selesai',
                'layanan_id' => $this->jenislayanan,
            ]);

            $this->resetInput();

            $this->dispatchBrowserEvent('alert', ['pesan' => 'Data Anda Berhasil Disimpan']);
        } else { // Jika Jenis Layanan Selain Layanan Mandiri
            // Cek Data Antrean Yang Tanggal Sekarang Dan Bukan Merupakan Layanan Mandiri Serta Data Yang Paling Akhir
            $cek = Antrean::where('date', now()->format('Y-m-d'))->whereNot(function ($query) use ($cekLayanan) {
                $query->where('layanan_id', '=', $cekLayanan->id);
            })->latest()->first();

            if ($cek == null) { // Jika Berbeda Hari Maka Nomor Antrean Di Reset Menjadi No 1.
                $insertDB = Antrean::create([
                    'nama' => $this->nama,
                    'nik_atau_npwp' => $this->niknpwp,
                    'no_telpon' => $this->notelpon,
                    'date' => now(),
                    'time' => now(),
                    'no_urut' => 1,
                    'status' => 'belum dilayani',
                    'layanan_id' => $this->jenislayanan,
                ]);

                $this->getAntreanId = $insertDB->id;
            } else { // Jika Hari Sama Maka Nomor Antrean Dilanjutkan.
                $insertDB = Antrean::create([
                    'nama' => $this->nama,
                    'nik_atau_npwp' => $this->niknpwp,
                    'no_telpon' => $this->notelpon,
                    'date' => now(),
                    'time' => now(),
                    'no_urut' => $cek->no_urut + 1,
                    'status' => 'belum dilayani',
                    'layanan_id' => $this->jenislayanan,
                ]);

                $this->getAntreanId = $insertDB->id;
            }

            $this->dispatchBrowserEvent('cetak', ['antrean' => $this->getAntreanId, 'url' => $this->url]);

            $this->dispatchBrowserEvent('alert', ['pesan' => 'Silahkan Ambil Nomor Antrian Anda']);

            $this->resetInput();
        }
    }

    // Reset Input
    protected function resetInput()
    {
        $this->reset(['nama', 'niknpwp', 'notelpon', 'jenislayanan', 'getAntreanId']);
    }
}
