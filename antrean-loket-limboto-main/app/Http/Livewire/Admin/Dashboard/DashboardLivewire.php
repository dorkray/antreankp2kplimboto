<?php

namespace App\Http\Livewire\Admin\Dashboard;

use App\Models\Antrean;
use App\Models\Loket;
use App\Models\User;
use Livewire\Component;

class DashboardLivewire extends Component
{
    public $quote = [
        'Membayar kewajiban ke perpajakan merupakan tugas yang berharga demi negara dan sesama warga Indonesia',
        'Perpajakan adalah harga yang dibayar oleh masyarakat, baik untuk kesempatan hidup tetap mapan dan beradab',
        'Yuk sama-sama bijak dalam membayar kewajiban pajak sebagai warga negara yang baik',
        'Denda adalah pajak untuk melakukan sesuatu yang salah, sedangkan pajak adalah denda untuk melakukan sesuatu yang benar',
        'Bayarlah pajak supaya kelangsungan hidup semakin berkualitas',
        'Warga negara yang baik dan patuh ialah membayar pajak di waktu yang tepat dan tidak pernah melewatkannya',
        'Mari semua semakin sadar dalam membayar pajak tepat waktu, karena itulah kewajiban sebagai rakyat yang baik',
    ];

    public $totalPengunjung;

    public $pengunjungToday;

    public $loketAktif;

    public $jumlahPegawai;

    public $pengujungTahunan = [];

    public function mount()
    {
        $getAntrean = Antrean::all();
        $getLoket = Loket::all();
        $getUser = User::all();
        $this->pengunjungToday = $getAntrean->where('date', now()->format('Y-m-d'))->count();
        $this->totalPengunjung = $getAntrean->count();
        $this->loketAktif = $getLoket->count();
        $this->jumlahPegawai = $getUser->count();
        $this->pengunjungByMonth();
    }

    public function render()
    {
        return view('livewire.admin.dashboard.dashboard-livewire')
        ->extends('layouts.admin')
        ->section('content');
    }

    public function pengunjungByMonth()
    {
        $antrean = Antrean::whereYear('date', now()->format('Y'))->get();
        $collect = collect($antrean);
        for ($i = 0; $i < 12; $i++) {
            if ($i < 10) {
                $filter = $collect->filter(function ($item) use ($i) {
                    return stripos($item['date'], now()->format('Y').'-0'.$i + 1) !== false;
                });
            } else {
                $filter = $collect->filter(function ($item) use ($i) {
                    return stripos($item['date'], now()->format('Y').'-'.$i + 1) !== false;
                });
            }
            $this->pengujungTahunan[$i] = count($filter);
        }
    }
}
