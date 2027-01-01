<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages', ['items' => Message::latest()->paginate(20)]);
    }

    public function markRead($locale, Message $message)
    {
        $message->update(['is_read' => true]);
        return back();
    }
}