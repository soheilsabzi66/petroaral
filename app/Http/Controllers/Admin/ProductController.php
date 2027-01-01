<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        return view('admin.products', ['items' => Product::orderBy('order')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.product-form', ['item' => new Product]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        Product::create($data);
        return redirect()->route('admin.products.index', ['locale' => app()->getLocale()])
            ->with('status', __('messages.saved'));
    }

    public function edit($locale, Product $product)
    {
        return view('admin.product-form', ['item' => $product]);
    }

    public function update(Request $request, $locale, Product $product)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($data);
        return back()->with('status', __('messages.saved'));
    }

    public function destroy($locale, Product $product)
    {
        $product->delete();
        return back();
    }

    private function validateData(Request $request): array
    {
        $v = $request->validate([
            'title_fa' => ['required','string','max:160'],
            'title_en' => ['required','string','max:160'],
            'desc_fa' => ['nullable','string'],
            'desc_en' => ['nullable','string'],
            'order' => ['nullable','integer'],
            'is_active' => ['nullable','boolean'],
        ]);
        $v['slug'] = Str::slug($request->title_en ?: $request->title_fa);
        $v['is_active'] = $request->boolean('is_active', true);
        $v['order'] = $request->integer('order', 0);
        return $v;
    }
}