<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Rfq;
use Illuminate\Http\Request;

class RfqController extends Controller
{
    public function index()
    {
        return view('admin.rfqs', ['items' => Rfq::latest()->paginate(20)]);
    }

    public function updateStatus(Request $request, $locale, Rfq $rfq)
    {
        $data = $request->validate(['status' => ['required','in:new,in_progress,done']]);
        $rfq->update(['status' => $data['status']]);
        return back();
    }
}