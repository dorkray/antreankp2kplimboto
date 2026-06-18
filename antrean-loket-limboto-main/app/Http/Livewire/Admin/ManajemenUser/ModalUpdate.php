<?php

namespace App\Http\Livewire\Admin\ManajemenUser;

use App\Models\Loket;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class ModalUpdate extends Component
{
    use LivewireAlert;
    use WithFileUploads;

    public $userId;

    public $user;

    public $userRole;

    public $roles;

    public $lokets;

    //form
    public $name;

    public $username;

    public $password;

    public $alamat;

    public $no_telpon;

    public $role_terpilih;

    public $loket_terpilih;

    public $avatar;

    public $listeners = [
        'getUserId',
        'getData',
    ];

    //validation
    protected $rules = [
        'name' => 'required',
        'username' => 'required|unique:users',
        'alamat' => 'required',
        'no_telpon' => 'required',
        'role_terpilih' => 'required',
        'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ];

    public function render()
    {
        return view('livewire.admin.manajemen-user.modal-update');
    }

    public function store()
    {
        // Update
        if ($this->user) {
            $user = $this->user;
            $this->validate([
                'name' => 'required',
                'username' => 'required|unique:users,username,'.$user->id,
                'alamat' => 'required',
                'no_telpon' => 'required',
                'avatar' => 'nullable',
            ]);

            if ($this->password) {
                $user->password = Hash::make($this->password);
            }

            $user->name = $this->name;
            $user->username = $this->username;
            $user->alamat = $this->alamat;
            $user->no_telpon = $this->no_telpon;
            if ($this->avatar != null) {
                if ($user->avatar != null && file_exists(public_path('storage/'.$user->avatar))) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $user->avatar = $this->avatar->store('avatars', 'public');
            }
            $user->save();

            $userRole = $this->userRole;
            $userRole->roles_id = $this->role_terpilih;
            $userRole->lokets_id = $this->loket_terpilih ? $this->loket_terpilih : null;
            $userRole->save();
        } else { //Insert
            $this->validate();
            $this->avatar->store('avatars', 'public');
            $simpenGambar = $this->avatar->store('avatars', 'public');
            $getNamaAvatar = str_replace('avatars/', '', $simpenGambar);
            $user = new User();
            $user->name = $this->name;
            $user->username = $this->username;
            $user->alamat = $this->alamat;
            $user->no_telpon = $this->no_telpon;
            $user->password = Hash::make($this->password);
            $user->avatar = 'avatars/'.$getNamaAvatar;
            $user->save();

            RoleUser::create([
                'users_id' => $user->id,
                'roles_id' => $this->role_terpilih,
                'lokets_id' => $this->loket_terpilih ? $this->loket_terpilih : null,
            ]);
        }

        $this->alert('success', 'success mengedit user');
        $this->emit('formCompleted');
    }

    public function getUserId($id)
    {
        $this->userId = $id;
        $this->user = User::find($id);
        $this->roles = Role::get();
        $this->userRole = RoleUser::where('users_id', $id)->first();
        $this->role_terpilih = $this->userRole->roles_id;
        $this->loket_terpilih = $this->userRole->lokets_id;
        $this->lokets = Loket::get();

        $this->name = $this->user->name;
        $this->username = $this->user->username;
        $this->alamat = $this->user->alamat;
        $this->no_telpon = $this->user->no_telpon;
    }

    public function getData()
    {
        $this->roles = Role::get();
        $this->lokets = Loket::get();
    }
}
