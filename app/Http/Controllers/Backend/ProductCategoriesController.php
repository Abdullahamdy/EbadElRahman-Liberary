<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductCategoriesController extends Controller
{
    private string $path = 'backend.product_categories.';

    public function index(Request $request)
    {
        $categories = ProductCategory::with('parent')
            ->withCount(['children', 'products'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q')->trim();
                $query->where('name', 'like', "%{$q}%");
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', (bool) $request->input('status'));
            })
            ->when($request->filled('parent_id'), function ($query) use ($request) {
                if ($request->input('parent_id') === 'main') {
                    $query->whereNull('parent_id');
                } else {
                    $query->where('parent_id', $request->input('parent_id'));
                }
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10);

        $mainCategories = ProductCategory::main()->orderBy('sort_order')->get();

        return view($this->path . 'index', compact('categories', 'mainCategories'));
    }

    public function create()
    {
        $mainCategories = ProductCategory::main()->orderBy('sort_order')->get();

        return view($this->path . 'create', compact('mainCategories'));
    }

    public function store(ProductCategoryRequest $request)
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->uploadCover($request->file('cover'));
        }

        ProductCategory::create($data);

        return redirect()->route('admin.product_categories.index')
            ->with('success', 'تم إضافة الصنف بنجاح');
    }

    public function show(string $id)
    {
        $category = ProductCategory::with(['parent', 'children', 'products' => function ($q) {
            $q->latest()->take(20);
        }])->withCount(['children', 'products'])->findOrFail($id);

        return view($this->path . 'show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = ProductCategory::findOrFail($id);
        $mainCategories = ProductCategory::main()
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->get();

        return view($this->path . 'edit', compact('category', 'mainCategories'));
    }

    public function update(ProductCategoryRequest $request, string $id)
    {
        $category = ProductCategory::findOrFail($id);
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('cover')) {
            $this->deleteCover($category->cover);
            $data['cover'] = $this->uploadCover($request->file('cover'));
        }

        $category->update($data);

        return redirect()->route('admin.product_categories.index')
            ->with('success', 'تم تحديث الصنف بنجاح');
    }

    public function destroy(string $id)
    {
        $category = ProductCategory::findOrFail($id);
        $this->deleteCover($category->cover);
        $category->delete();

        return redirect()->route('admin.product_categories.index')
            ->with('success', 'تم حذف الصنف بنجاح');
    }

    private function uploadCover($file): string
    {
        $dir = public_path('uploads/categories');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/categories/' . $filename;
    }

    private function deleteCover(?string $coverPath): void
    {
        if ($coverPath && str_starts_with($coverPath, 'uploads/') && File::exists(public_path($coverPath))) {
            File::delete(public_path($coverPath));
        }
    }
}
