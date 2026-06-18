<?php

namespace App\Http\Livewire\Admin\ManajemenKonten;

use App\Models\{
    Konten
};
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class ModalUpdate extends Component
{
    use LivewireAlert;
    use WithFileUploads;

    public $kontenId;

    public $konten;

    //form
    public $type;

    public $url;

    public $file;

    public $listeners = [
        'getKontenId',
    ];

    //validation
    protected $rules = [
        'file' => 'required',
    ];

    protected $messages = [
        'required' => 'Silahkan Upload File Video Terlebih Dahulu',
    ];

    public function mount()
    {
        $this->type = 'video';
    }

    public function render()
    {
        return view('livewire.admin.manajemen-konten.modal-update');
    }

    public function store()
    {
        $this->validate();
        if ($this->konten) {
            $konten = $this->konten;
            Storage::disk('public')->delete($konten->file_video);
            $konten->url_video = null;
            $konten->file_video = null;

            if ($this->type == 'url') {
                $konten->url_video = $this->url;
            } else {
                $ekstensi = $this->file->getClientOriginalExtension();
                $nama_file = 'video-'.Carbon::now()->timestamp.'.'.$ekstensi;
                $pathFile = Storage::disk('public')->putFileAs('konten', $this->file, $nama_file);

                $konten->file_video = $pathFile;
            }

            $konten->save();
        } else {
            if ($this->type == 'url') {
                $konten = Konten::create([
                    'url_video' => $this->url,
                ]);
            } else {
                $ekstensi = $this->file->getClientOriginalExtension();
                $nama_file = 'video-'.Carbon::now()->timestamp.'.'.$ekstensi;
                $pathFile = Storage::disk('public')->putFileAs('konten', $this->file, $nama_file);

                $konten = Konten::create([
                    'file_video' => $pathFile,
                ]);
            }
        }

        $this->alert('success', 'success mengedit konten');
        $this->emit('formCompleted');
    }

    public function getKontenId($id)
    {
        $this->kontenId = $id;
        $this->konten = Konten::find($id);

        $this->url = $this->konten->url_video;
        $this->type = 'video';
    }
}
