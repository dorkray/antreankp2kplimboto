<?php

namespace App\Http\Livewire\Admin\RekapAntrean;

use Livewire\Component;

class RekapAntreanLivewire extends Component
{
    public function render()
    {
        return view('livewire.admin.rekap-antrean.rekap-antrean-livewire')
        ->extends('layouts.admin')
        ->section('content');
    }
}
