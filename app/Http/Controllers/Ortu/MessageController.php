<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Orangtua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $selectedContact = $request->get('contact');
        
        // Get all teachers (guru, wali, bk)
        $contacts = User::whereIn('level', ['guru', 'wali', 'bk'])
            ->where('is_active', true)
            ->where('user_id', '!=', $user->user_id)
            ->with('guru')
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
            $activeContact = User::with('guru')->find($selectedContact);
            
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
        
        return view('ortu.messages', compact('contacts', 'messages', 'activeContact'));
    }
    
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,user_id',
            'message' => 'required|string'
        ]);
        
        // Validate receiver is guru/wali/bk
        $receiver = User::find($request->receiver_id);
        if (!in_array($receiver->level, ['guru', 'wali', 'bk'])) {
            return back()->with('error', 'Pesan hanya dapat dikirim ke guru');
        }
        
        Message::create([
            'sender_id' => Auth::user()->user_id,
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'is_read' => false
        ]);
        
        return redirect()->route('ortu.messages', ['contact' => $request->receiver_id])->with('success', 'Pesan berhasil dikirim');
    }
}
