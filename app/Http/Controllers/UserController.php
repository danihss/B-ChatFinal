<?php

namespace App\Http\Controllers;

use App\Models\User;
use Livewire\Livewire;

class UserController extends Controller
{
    public function index()
    {
        $user = User::find(1); // ambil data user dari database
        return view('livewire.swiper.swiper', compact('user'));
    }

}
