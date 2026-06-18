<?php

namespace App\Http\Livewire\Guest\HomeScreen;

use App\Models\Antrean;
use App\Models\Konten;
use App\Models\Loket;
use Carbon\Carbon;
use hisorange\BrowserDetect\Parser as Browser;
use Livewire\Component;

class Index extends Component
{
    public $lokets;

    public $antreanTerakhir;

    public $video;

    public $jumlah;

    public $cekBrowser;

    public function mount()
    {
        $this->lokets = Loket::get();
        $this->video = Konten::all();
        $this->jumlah = $this->video->count();

        $cek = Browser::isFirefox();
        if ($cek) {
            $this->cekBrowser = true;
        } else {
            $this->cekBrowser = false;
        }
    }

    public function render()
    {
        return view('livewire.guest.home-screen.index');
    }

    public function refreshLoket()
    {
    }

    public function refreshAntreanTerakhir()
    {
        $this->antreanTerakhir = Antrean::where('date', '=', Carbon::now()->toDateString())->where('status', 'sedang berlangsung')->latest('updated_at')->first();
    }
}
