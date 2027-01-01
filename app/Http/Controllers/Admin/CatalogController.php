<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Catalog;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index()
    {
        return view('admin.catalogs', ['items' => Catalog::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.catalog-form', ['item' => new Catalog]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_fa' => ['required','string','max:160'],
            'title_en' => ['required','string','max:160'],
            'desc_fa' => ['nullable','string'],
            'desc_en' => ['nullable','string'],
            'file' => ['required','file','mimes:pdf','max:20480'],
        ]);
        $path = $request->file('file')->store('catalogs', 'public');
        Catalog::create([
            'title_fa' => $data['title_fa'],
            'title_en' => $data['title_en'],
            'desc_fa' => $data['desc_fa'] ?? null,
            'desc_en' => $data['desc_en'] ?? null,
            'file_path' => $path,
            'is_active' => true,
        ]);
        return redirect()->route('admin.catalogs.index', ['locale' => app()->getLocale()])
            ->with('status', __('messages.saved'));
    }

    public function edit($locale, Catalog $catalog)
    {
        return view('admin.catalog-form', ['item' => $catalog]);
    }

    public function update(Request $request, $locale, Catalog $catalog)
    {
        $data = $request->validate([
            'title_fa' => ['required','string','max:160'],
            'title_en' => ['required','string','max:160'],
            'desc_fa' => ['nullable','string'],
            'desc_en' => ['nullable','string'],
        ]);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('catalogs', 'public');
        }
        $catalog->update($data);
        return back()->with('status', __('messages.saved'));
    }

    public function destroy($locale, Catalog $catalog)
    {
        $catalog->delete();
        return back();
    }
}