<?php

namespace App\Http\Livewire\Admin\ManajemenKonten;

use App\Models\{
    Konten
};
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $action;

    public $model;

    public $kontens;

    public $listeners = [
        'formCompleted',
        'deleteKonten',
    ];

    public function mount()
    {
        $this->kontens = Konten::get()->toArray();
    }

    public function render()
    {
        return view('livewire.admin.manajemen-konten.index');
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

    public function updateKonten($id)
    {
        $this->action = 'update';
        $this->model = 'konten';
        $this->emit('getKontenId', $id);
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function createKonten()
    {
        $this->action = 'create';
        $this->model = 'konten';
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function confirmDeleteKonten($id)
    {
        $this->kontenId = $id;
        $this->alert('warning', 'Yakin Delete Konten ?', [
            'position' => 'center',
            'toast' => false,
            'timer' => null,
            'showDenyButton' => true,
            'showCancelButton' => true,
            'denyButtonText' => 'Delete',
            'onDenied' => 'deleteKonten',
        ]
        );
    }

    public function deleteKonten()
    {
        $konten = Konten::find($this->kontenId);
        Storage::disk('public')->delete($konten->file_video);
        Konten::destroy($konten->id);
        $this->mount();
        $this->alert('success', 'success menghapus konten');
    }
}
