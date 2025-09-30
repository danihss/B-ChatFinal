<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Menampilkan semua pesan yang dikirim dan diterima
    public function index()
    {
        $user = Auth::user();
        $sentMessages = $user->sentMessages;
        $receivedMessages = $user->receivedMessages;

        return view('messages.index', compact('sentMessages', 'receivedMessages'));
    }

    // Menampilkan pesan tertentu
    public function show($id)
    {
        $message = Message::findOrFail($id);

        return view('messages.show', compact('message'));
    }

    // Mengirim pesan baru
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $message = new Message();
        $message->sender_id = $user->id;
        $message->receiver_id = $request->receiver_id;
        $message->content = $request->content;
        $message->save();

        return redirect()->route('messages.index')->with('status', 'Message sent!');
    }

    // Menghapus pesan
    public function destroy($id)
    {
        $message = Message::findOrFail($id);

        // Pastikan user yang login adalah pengirim atau penerima pesan
        if ($message->sender_id == Auth::id() || $message->receiver_id == Auth::id()) {
            $message->delete();
            return redirect()->route('messages.index')->with('status', 'Message deleted.');
        }

        return redirect()->route('messages.index')->with('error', 'You cannot delete this message.');
    }
}
