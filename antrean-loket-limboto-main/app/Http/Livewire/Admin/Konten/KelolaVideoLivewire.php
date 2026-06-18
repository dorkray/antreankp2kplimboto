<?php

namespace App\Http\Livewire\Admin\Konten;

use App\Models\Layanan;
use Livewire\Component;

class KelolaVideoLivewire extends Component
{
    public $hellothere;

    public function mount()
    {
        $this->hellothere = Layanan::take(1)->get();
    }

    public function render()
    {
        return view('livewire.admin.konten.kelola-video-livewire')->extends('layouts.admin')->section('content');
    }
}
