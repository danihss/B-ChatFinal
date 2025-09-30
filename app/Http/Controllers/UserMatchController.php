<?php

namespace App\Http\Controllers;

use App\Models\UserMatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMatchController extends Controller
{
    // Menampilkan semua match user yang login
    public function index()
    {
        $user = Auth::user();
        $matches = $user->matches;

        return view('matches.index', compact('matches'));
    }

    // Menampilkan detail match tertentu
    public function show($id)
    {
        $match = UserMatch::findOrFail($id);

        return view('matches.show', compact('match'));
    }

    // Membuat match baru (jika user saling menyukai)
    public function store(Request $request)
    {
        $request->validate([
            'liked_user_id' => 'required|exists:users,id',
        ]);

        $user = Auth::user();
        $likedUserId = $request->liked_user_id;

        // Cek jika match sudah ada dan mutual
        $existingMatch = UserMatch::where('user_id', $user->id)
            ->where('liked_user_id', $likedUserId)
            ->first();

        if ($existingMatch) {
            // Jika mutual match (berarti kedua user saling menyukai)
            $existingMatch->is_mutual = true;
            $existingMatch->save();

            return redirect()->route('matches.index')->with('status', 'You have a mutual match!');
        }

        // Jika belum ada match, buatkan data match baru
        $userMatch = new UserMatch();
        $userMatch->user_id = $user->id;
        $userMatch->liked_user_id = $likedUserId;
        $userMatch->is_mutual = false;
        $userMatch->save();

        return redirect()->route('matches.index')->with('status', 'Match created!');
    }

    // Menghapus match
    public function destroy($id)
    {
        $userMatch = UserMatch::findOrFail($id);
        
        // Pastikan user yang login adalah salah satu yang terlibat dalam match
        if ($userMatch->user_id == Auth::id() || $userMatch->liked_user_id == Auth::id()) {
            $userMatch->delete();
            return redirect()->route('matches.index')->with('status', 'Match deleted.');
        }

        return redirect()->route('matches.index')->with('error', 'You cannot delete this match.');
    }
}
