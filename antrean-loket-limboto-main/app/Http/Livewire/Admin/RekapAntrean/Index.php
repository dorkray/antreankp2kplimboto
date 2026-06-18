<?php

namespace App\Http\Livewire\Admin\RekapAntrean;

use App\Models\{
    Antrean
};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Index extends Component
{
    public $tgl_awal;

    public $tgl_akhir;

    public $antreans;

    public function mount()
    {
        $this->tgl_akhir = Carbon::now()->toDateString();
        $this->tgl_awal = Carbon::now()->firstOfMonth()->toDateString();
        $this->antreans = Antrean::select(DB::raw('DATE(date) as date'), DB::raw('count(*) as antrean'))->whereBetween('date', [$this->tgl_awal, $this->tgl_akhir])->groupBy('date')->get()->toArray();
    }

    public function render()
    {
        return view('livewire.admin.rekap-antrean.index');
    }

    public function changeDate()
    {
        $this->antreans = Antrean::select(DB::raw('DATE(date) as date'), DB::raw('count(*) as antrean'))->whereBetween('date', [$this->tgl_awal, $this->tgl_akhir])->groupBy('date')->get()->toArray();
    }
}
