<?php

namespace App\Http\Livewire\Admin\ManajemenUser;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert;

    public $action;

    public $model;

    public $users;

    public $listeners = [
        'formCompleted',
        'deleteUser',
    ];

    public function mount()
    {
        $this->users = User::get()->toArray();
    }

    public function render()
    {
        return view('livewire.admin.manajemen-user.index');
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

    public function updateUser($id)
    {
        $this->action = 'update';
        $this->model = 'user';
        $this->emit('getUserId', $id);
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function createUser()
    {
        $this->action = 'create';
        $this->model = 'user';
        $this->emit('getData');
        $this->dispatchBrowserEvent('openShowModal');
    }

    public function confirmDeleteUser($id)
    {
        $this->userId = $id;
        $this->alert('warning', 'Yakin Delete User ?', [
            'position' => 'center',
            'toast' => false,
            'timer' => null,
            'showDenyButton' => true,
            'showCancelButton' => true,
            'denyButtonText' => 'Delete',
            'onDenied' => 'deleteUser',
        ]
        );
    }

    public function deleteUser()
    {
        $user = User::find($this->userId);
        Storage::disk('public')->delete($user->avatar);
        User::destroy($user->id);

        $this->mount();
        $this->alert('success', 'success menghapus user');
    }

    public function tambahRoleUser($id)
    {
        $this->action = 'create';
        $this->model = 'role';
        $this->emit('getUserIdRole', $id);
    }
}
