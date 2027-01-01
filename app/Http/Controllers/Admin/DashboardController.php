<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Rfq;
use App\Models\User;
use App\Models\Message;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'rfqsCount' => Rfq::where('status','new')->count(),
            'messagesCount' => Message::where('is_read', false)->count(),
            'latestRfqs' => Rfq::latest()->take(5)->get(),
        ]);
    }
}