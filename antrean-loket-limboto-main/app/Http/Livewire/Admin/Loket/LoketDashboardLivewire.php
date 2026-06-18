<?php

namespace App\Http\Livewire\Admin\Loket;

use App\Events\SendPusherNotification;
use App\Models\Antrean;
use App\Models\Layanan;
use App\Models\Loket;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class LoketDashboardLivewire extends Component
{
    use WithPagination;

    public $mulai = false;

    public $getLoketData;

    public $noAntrean;

    public $antreanData;

    public $sisaAntrean;

    public $getLayanan;

    public $getAntreanData;

    public $text = 'Belum Terdapat Antrean, Antrean Off!';

    public $tombol = false;

    public $skipAntrean;

    public $antreanTmp;

    protected $listeners = [
        'suaraHabis' => 'suara',
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount($loketId)
    {
        $this->getLoketData = Loket::find($loketId);

        $updateStatus = Antrean::where('date', now()->format('Y-m-d'))
            ->where('loket_id', $loketId)
            ->where('status', 'sedang berlangsung')
            ->update([
                'status' => 'skip',
            ]);
    }

    public function render()
    {
        // Get Layanan
        $this->getLayanan = Layanan::where('nama_layanan', 'Layanan Mandiri')->first();
        $getLayanan = $this->getLayanan;

        // Get Sisa Antrean
        $this->sisaAntrean = count(Antrean::where('date', now()->format('Y-m-d'))->where('status', 'belum dilayani')
        ->whereNot(function ($query) use ($getLayanan) {
            $query->where('layanan_id', '=', $getLayanan->id);
        })->get());

        // Get Skip Antrean
        $skipAntrean2 = Antrean::where('date', now()->format('Y-m-d'))
            ->where('status', 'skip')
            ->whereNot(function ($query) use ($getLayanan) {
                $query->where('layanan_id', '=', $getLayanan->id);
            })
            ->orderBy('no_urut', 'desc')
            ->paginate(5);

        return view('livewire.admin.loket.loket-dashboard-livewire', ['skipAntrean2' => $skipAntrean2])
        ->extends('layouts.admin')
        ->section('content');
    }

    public function mulaiAntrean()
    {
        $this->mulai = true;
        $this->getAntrean();
    }

    protected function getAntrean()
    {
        $getLayanan = $this->getLayanan;
        $this->getAntreanData = Antrean::where('date', now()->format('Y-m-d'))->where('status', 'belum dilayani')
        ->whereNot(function ($query) use ($getLayanan) {
            $query->where('layanan_id', '=', $getLayanan->id);
        })->first();

        if ($this->getAntreanData == null) {
            $this->mulai = false;
            $this->dispatchBrowserEvent('removeBackdrop');
            $this->dispatchBrowserEvent('antrean', ['pesan' => 'Antrean Habis!']);
        } else {
            $updateStatus = Antrean::where('id', $this->getAntreanData->id)->update([
                'status' => 'sedang berlangsung',
                'loket_id' => $this->getLoketData->id,
                'user_id' => Auth::user()->id,
            ]);
            $this->noAntrean = $this->getAntreanData->no_urut;

            return $this->antreanData = $this->getAntreanData;
        }
    }

    public function skipAntrean()
    {
        $updateStatus = Antrean::where('id', $this->getAntreanData->id)->update([
            'status' => 'skip',
            'loket_id' => $this->getLoketData->id,
        ]);
        $this->dispatchBrowserEvent('tutupModal');
        $this->mulai = true;
        $this->getAntrean();
    }

    public function selanjutnyaAntrean()
    {
        $updateStatus = Antrean::where('id', $this->getAntreanData->id)->update([
            'status' => 'selesai',
            'loket_id' => $this->getLoketData->id,
        ]);
        $this->dispatchBrowserEvent('tutupModal');
        $this->mulai = true;
        $this->getAntrean();
    }

    public function skipPanggil($dataId)
    {
        if ($this->mulai) {
            $this->antreanTmp = Antrean::find($dataId);
            $this->dispatchBrowserEvent('showModal');
        } else {
            $getData = Antrean::find($dataId);
            $updateStatus = Antrean::where('id', $dataId)->update([
                'status' => 'sedang berlangsung',
                'loket_id' => $this->getLoketData->id,
                'user_id' => Auth::user()->id,
            ]);
            $this->mulai = true;
            $this->noAntrean = $getData->no_urut;
            $this->antreanData = $getData;
            $this->getAntreanData = $this->antreanData;
        }
    }

    public function dataSementara()
    {
        $getData = Antrean::find($this->antreanTmp->id);
        $updateDataSebelumnya = Antrean::where('id', $this->antreanData->id)
            ->update([
                'status' => 'selesai',
                'loket_id' => $this->getLoketData->id,
            ]);
        $this->dispatchBrowserEvent('closeModal');
        $updateStatus = Antrean::where('id', $this->antreanTmp->id)->update([
            'status' => 'sedang berlangsung',
            'loket_id' => $this->getLoketData->id,
            'user_id' => Auth::user()->id,
        ]);
        $this->noAntrean = $getData->no_urut;
        $this->antreanData = $getData;
        $this->getAntreanData = $this->antreanData;
    }

    public function panggil()
    {
        $this->tombol = true;

        event(new SendPusherNotification($this->antreanData->hasLayanan->kode_layanan, $this->antreanData->no_urut, $this->getLoketData->id));

        //Kirim Event Matikan Tombol
        $this->dispatchBrowserEvent('audioPlay');
    }

    public function suara()
    {
        $this->tombol = false;
    }
}
