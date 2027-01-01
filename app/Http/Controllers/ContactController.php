<?php
namespace App\Http\Controllers;
use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show() { return view('contact'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email'],
            'subject' => ['nullable','string','max:160'],
            'body' => ['required','string','max:2000'],
        ]);
        Message::create($data);
        return back()->with('status', __('messages.saved'));
    }
}