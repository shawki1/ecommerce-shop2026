<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|unique:products,sku',
            'category_id' => 'required|exists:categories,id'
        ]);
        
        // إنشاء slug فريد (هذا هو الإصلاح الرئيسي)
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        
        // التأكد من أن slug غير مكرر
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $validated['slug'] = $slug;
        
        // رفع الصورة الرئيسية
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->move(public_path('images/products'), $imageName);
            $validated['image'] = 'images/products/' . $imageName;
        }
        
        // رفع معرض الصور
        if ($request->hasFile('gallery')) {
            $galleryImages = [];
            foreach ($request->file('gallery') as $file) {
                $fileName = time() . '_' . uniqid() . '_' . $file->getClientOriginalName();
                $file->move(public_path('images/products/gallery'), $fileName);
                $galleryImages[] = 'images/products/gallery/' . $fileName;
            }
            $validated['gallery'] = json_encode($galleryImages);
        }
        
        // إنشاء المنتج
        Product::create($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }
    
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, Product $product)
    {
        // التحقق من صحة البيانات
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'sku' => 'required|unique:products,sku,' . $product->id,
            'category_id' => 'required|exists:categories,id'
        ]);
        
        // إنشاء slug فريد مع تجاهل المنتج الحالي
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;
        
        // التأكد من أن slug غير مكرر (باستثناء المنتج الحالي)
        while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        $validated['slug'] = $slug;
        
        // رفع الصورة الرئيسية الجديدة (إذا وجدت)
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة إذا وجدت
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->extension();
            $image->move(public_path('images/products'), $imageName);
            $validated['image'] = 'images/products/' . $imageName;
        }
        
        // تحديث المنتج
        $product->update($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }
    
    public function destroy(Product $product)
    {
        // حذف الصورة الرئيسية إذا وجدت
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        
        // حذف معرض الصور إذا وجد
        if ($product->gallery) {
            $galleryImages = json_decode($product->gallery, true);
            if (is_array($galleryImages)) {
                foreach ($galleryImages as $image) {
                    if (file_exists(public_path($image))) {
                        unlink(public_path($image));
                    }
                }
            }
        }
        
        // حذف المنتج
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }
}