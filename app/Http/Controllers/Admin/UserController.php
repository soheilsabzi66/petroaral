<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users', ['users' => User::latest()->paginate(20)]);
    }

    public function updateRole(Request $request, $locale, User $user)
    {
        $data = $request->validate(['role' => ['required','in:admin,sales,customer']]);
        $user->update(['role' => $data['role']]);
        return back()->with('status', __('messages.saved'));
    }

    public function updateStatus(Request $request, $locale, User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('status', __('messages.saved'));
    }
}