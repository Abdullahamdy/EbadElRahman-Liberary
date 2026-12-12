<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->trim();
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('product_name', 'like', "%{$q}%")
                        ->orWhere('product_code', 'like', "%{$q}%")
                        ->orWhere('brand_or_publisher', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('product_category_id', $request->input('category_id'));
            })
            ->when($request->filled('product_type'), function ($query) use ($request) {
                $query->where('product_type', $request->input('product_type'));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (bool) $request->input('status'));
            })
            ->latest('id')
            ->paginate(10);

        $categories = ProductCategory::with('children')->main()->orderBy('sort_order')->get();
        $productTypes = Product::PRODUCT_TYPES;

        return view('backend.products.index', compact('products', 'categories', 'productTypes'));
    }

    public function create()
    {
        $categories = ProductCategory::with('children')->main()->orderBy('sort_order')->get();
        $productTypes = Product::PRODUCT_TYPES;

        return view('backend.products.create', compact('categories', 'productTypes'));
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['product_name'] = $data['name'];
        $data['featured'] = $request->boolean('featured');

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->uploadCover($request->file('cover'));
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'تم إنشاء المنتج بنجاح');
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('backend.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = ProductCategory::with('children')->main()->orderBy('sort_order')->get();
        $productTypes = Product::PRODUCT_TYPES;

        return view('backend.products.edit', compact('product', 'categories', 'productTypes'));
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();
        $data['product_name'] = $data['name'];
        $data['featured'] = $request->boolean('featured');

        if ($request->hasFile('cover')) {
            $this->deleteCover($product->cover);
            $data['cover'] = $this->uploadCover($request->file('cover'));
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $this->deleteCover($product->cover);
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'تم حذف المنتج بنجاح');
    }

    private function uploadCover($file): string
    {
        $dir = public_path('uploads/products');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteCover(?string $coverPath): void
    {
        if ($coverPath && str_starts_with($coverPath, 'uploads/') && File::exists(public_path($coverPath))) {
            File::delete(public_path($coverPath));
        }
    }
}
