<?php
namespace App\Http\Controllers;
use App\Models\Rfq;
use Illuminate\Http\Request;

class RfqController extends Controller
{
    public function create(Request $request)
    {
        return view('rfq.create', ['productId' => $request->get('product')]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email'],
            'phone' => ['required','string','max:30'],
            'company' => ['nullable','string','max:120'],
            'product_id' => ['nullable','exists:products,id'],
            'message' => ['required','string','max:2000'],
        ]);
        $data['user_id'] = auth()->id();
        Rfq::create($data);
        return back()->with('status', __('messages.rfq_sent'));
    }
}