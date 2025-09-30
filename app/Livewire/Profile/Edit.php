<?php

namespace App\Http\Livewire\Profile;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Edit extends Component
{
    use WithFileUploads;

    public $name, $bio, $photos = [];  // Ubah $photo jadi array
    public $currentPhoto;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->bio = $user->bio;
        $this->currentPhoto = $user->photo;
    }

    public function save()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'photos.*' => 'nullable|image|max:2048',  // Validasi untuk setiap foto
        ]);

        $user->name = $this->name;
        $user->bio = $this->bio;

        if (count($this->photos) > 0) {
            $paths = [];
            foreach ($this->photos as $photo) {
                $path = $photo->store('uploads', 'public');
                $paths[] = 'storage/' . $path;
            }
            // Menyimpan paths foto ke database jika diperlukan
            $user->photos = json_encode($paths);
        }

        $user->save();
        session()->flash('success', 'Profil berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.profile.edit');
    }
}
