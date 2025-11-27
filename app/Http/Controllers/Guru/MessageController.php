<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $selectedContact = $request->get('contact');
        
        // Get all parents (only ortu role)
        $contacts = User::where('level', 'ortu')
            ->where('is_active', true)
            ->where('user_id', '!=', $user->user_id)
            ->with('orangtua.siswa')
            ->get();
        
        // Get last message for each contact
        foreach($contacts as $contact) {
            $lastMessage = Message::where(function($q) use ($user, $contact) {
                $q->where('sender_id', $user->user_id)->where('receiver_id', $contact->user_id);
            })->orWhere(function($q) use ($user, $contact) {
                $q->where('sender_id', $contact->user_id)->where('receiver_id', $user->user_id);
            })->orderBy('created_at', 'desc')->first();
            
            $contact->last_message = $lastMessage;
            $contact->unread_count = Message::where('sender_id', $contact->user_id)
                ->where('receiver_id', $user->user_id)
                ->where('is_read', false)
                ->count();
        }
        
        // Sort by last message time
        $contacts = $contacts->sortByDesc(function($contact) {
            return $contact->last_message ? $contact->last_message->created_at : null;
        });
        
        $messages = [];
        $activeContact = null;
        
        if ($selectedContact) {
            $activeContact = User::with('orangtua.siswa')->find($selectedContact);
            
            // Get conversation with selected contact
            $messages = Message::where(function($q) use ($user, $selectedContact) {
                $q->where('sender_id', $user->user_id)->where('receiver_id', $selectedContact);
            })->orWhere(function($q) use ($user, $selectedContact) {
                $q->where('sender_id', $selectedContact)->where('receiver_id', $user->user_id);
            })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();
            
            // Mark as read
            Message::where('sender_id', $selectedContact)
                ->where('receiver_id', $user->user_id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }
        
        return view('guru.messages', compact('contacts', 'messages', 'activeContact'));
    }
    
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,user_id',
            'message' => 'required|string'
        ]);
        
        // Validate receiver is ortu
        $receiver = User::find($request->receiver_id);
        if ($receiver->level !== 'ortu') {
            return back()->with('error', 'Pesan hanya dapat dikirim ke orang tua');
        }
        
        Message::create([
            'sender_id' => Auth::user()->user_id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false
        ]);
        
        return redirect()->route('guru.messages', ['contact' => $request->receiver_id])->with('success', 'Pesan berhasil dikirim');
    }
}
