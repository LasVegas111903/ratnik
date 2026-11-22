<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function rules(): array
    {
        return [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:10000',
            'price' => 'required|numeric|min:0|max:99999999',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|max:4096',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function index()
    {
        return view('admin.products.index', [
            'products' => Product::with('category')->latest()->paginate(15),
        ]);
    }

    public function create()
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
            if (!$image) {
                return back()->withInput()->withErrors(['image' => 'Не удалось сохранить изображение.']);
            }
            $data['image'] = $image;
        }

        $data['is_active'] = $request->boolean('is_active');
        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Товар создан.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules());
        $oldImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            if (!$newImage) {
                return back()->withInput()->withErrors(['image' => 'Не удалось сохранить изображение.']);
            }

            $oldImage = $product->image;
            $data['image'] = $newImage;
        }

        $data['is_active'] = $request->boolean('is_active');
        $product->update($data);

        // Удаляем старое изображение только после сохранения нового товара.
        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.products.index')->with('success', 'Товар обновлён.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists() || $product->reviews()->exists()) {
            $product->update(['is_active' => false]);

            return back()->with('success', 'Товар скрыт: он связан с историей заказов или отзывами.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Товар удалён.');
    }
}
