<?php

namespace App\Http\Livewire\Admin\ManajemenLoket;

use App\Models\{
    Loket
};
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class ModalUpdate extends Component
{
    use LivewireAlert;

    public $loketId;

    public $loket;

    //form
    public $nama_loket;

    public $listeners = [
        'getLoketId',
    ];

    //validation
    protected $rules = [
        'nama_loket' => 'required|numeric|min:1',
    ];

    protected $messages = [
        'required' => 'Kolom Nama Loket Wajib Diisi!',
        'numeric' => 'Masukkan Data Dalam Bentuk Angka',
        'min' => 'Nama Loket Minimal Angka 1',
    ];

    public function render()
    {
        return view('livewire.admin.manajemen-loket.modal-update');
    }

    public function store()
    {
        $this->validate();
        if ($this->loket) {
            $loket = $this->loket;

            $loket->nama_loket = $this->nama_loket;
            $loket->save();
        } else {
            $Loket = Loket::create([
                'nama_loket' => $this->nama_loket,
            ]);
        }

        $this->alert('success', 'success mengedit loket');
        $this->emit('formCompleted');
    }

    public function getLoketId($id)
    {
        $this->loketId = $id;
        $this->loket = Loket::find($id);

        $this->nama_loket = $this->loket->nama_loket;
    }
}
