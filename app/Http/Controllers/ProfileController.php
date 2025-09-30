<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Faculty;
use App\Models\Major;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
    $user = auth()->user();

    // Validasi minimal
    $request->validate([
        'faculty_id' => 'nullable|exists:faculties,id',
        'major_id' => 'nullable|exists:majors,id',
        'name' => 'required|string|max:255',
        'gender' => 'required|in:male,female',
        'description' => 'nullable|string|max:1000',
        'password' => 'nullable|string|min:8',
        'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp',
        'birthdate' => 'nullable|date',
        'status' => 'nullable|in:single,taken,complicated',
        'campus' => 'nullable|in:BINUS @Kemanggisan,BINUS @Alam Sutera,BINUS @Senayan,BINUS @Bekasi,BINUS @Bandung,BINUS @Malang,BINUS @Semarang',


    ]);

    // Update nama
    $user->name = $request->name;
    $user->gender = $request->gender;
    $user->description = $request->description;
    $user->birthdate = $request->birthdate;
    $user->status = $request->status;
    $user->campus = $request->campus;
    $user->faculty_id = $request->faculty_id;
    $user->major_id = $request->major_id;


    // Update password jika diisi
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    // Ambil array foto sebelumnya
    $photos = $user->photos ?? [];

    // Ganti hanya index foto yang dikirim di form
    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $index => $file) {
            if ($file) {
                // Simpan file baru
                $path = $file->store('profile_photos', 'public');

                // Hapus file lama jika ada
                if (isset($photos[$index])) {
                    Storage::disk('public')->delete($photos[$index]);
                }

                // Replace index terkait
                $photos[$index] = $path;
            }
        }
    }

    // Pastikan maksimal 4 foto
    $photos = array_slice($photos, 0, 4);
    $user->photos = $photos;

    $user->save();

    session()->flash('success', 'Profile edited!');

    return redirect()->route('profile');
    }


    public function destroy()
    {
        $user = auth()->user();

        if ($user->photos) {
            foreach ($user->photos as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $user->delete();

        return redirect('/')->with('message', 'Account deleted.');
    }
    public function getMajors($facultyId)
    {
        $majors = Major::where('faculty_id', $facultyId)->get();

        return response()->json([
            'majors' => $majors
        ]);
    }
    public function edit()
    {
        $faculties = Faculty::all();  // Ambil semua data fakultas
        $majors = Major::all();        // Ambil semua data jurusan

        return view('profile.edit', compact('faculties', 'majors'));  // Kirim data ke view
    }
}

