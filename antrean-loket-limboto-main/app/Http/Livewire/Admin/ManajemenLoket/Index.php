<?php

namespace App\Http\Livewire\Admin\ManajemenLoket;

use App\Models\{
    Loket
};
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $action;

    public $model;

    public $lokets;

    public $listeners = [
        'formCompleted',
        'deleteLoket',
    ];

    public function mount()
    {
        $this->lokets = Loket::get()->toArray();
    }

    public function render()
    {
        return view('livewire.admin.manajemen-loket.index');
    }

    public function dismissShowModal()
    {
        $this->dispatchBrowserEvent('closeShowModal');
    }

    public function formCompleted()
    {
        $this->action = null;
        $this->model = null;
        $this->mount();
        $this->dispatchBrowserEvent('closeShowModal');
    }

    public function updateLoket($id)
    {
        $this->action = 'update';
        $this->model = 'loket';
        $this->emit('getLoketId', $id);
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function createLoket()
    {
        $this->action = 'create';
        $this->model = 'loket';
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function confirmDeleteLoket($id)
    {
        $this->loketId = $id;
        $this->alert('warning', 'Yakin Delete Loket ?', [
            'position' => 'center',
            'toast' => false,
            'timer' => null,
            'showDenyButton' => true,
            'showCancelButton' => true,
            'denyButtonText' => 'Delete',
            'onDenied' => 'deleteLoket',
        ]
        );
    }

    public function deleteLoket()
    {
        $loket = Loket::find($this->loketId);
        Loket::destroy($loket->id);
        $this->mount();
        $this->alert('success', 'success menghapus loket');
    }
}
