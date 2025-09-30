<?php

namespace app\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreateAccount extends Component
{
    public $full_name = '';
    public $birthday;
    public $email;

    // Simpan profil pengguna
    public function saveProfile()
    {
        // Validasi data input
        $validatedData = $this->validate([
            'full_name' => 'required|string|max:255',
            'birthday' => 'required|date',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);

        // Mendapatkan pengguna yang sedang login
        $user = Auth::user();

        // Update data pengguna
        $user->update($validatedData);

        // Memberikan pesan sukses setelah berhasil
        session()->flash('message', 'Profile updated successfully!');

        // Mengarahkan pengguna ke halaman dashboard
        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.pages.auth.create-account');
    }
}
