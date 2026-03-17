<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use App\Models\Products;

class CategoriesController extends Controller
{
    /**
     * Hiển thị danh sách categories.
     */
    public function index()
    {
        $categories = Categories::all();
        return view('ListCategories', compact('categories'));
    }

    /**
     * Thêm mới 1 category.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sport_name' => 'required|string|max:255',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Categories::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        Categories::create([
            'name' => $request->name,
            'sport_name' => $request->sport_name,
            'slug' => $slug,
        ]);

        return redirect()->route('admin.categories.index')->with('message', 'Thêm mới thành công!');
    }

    /**
     * Cập nhật 1 category.
     */
    public function update(Request $request, $id)
    {
        $category = Categories::find($id);
        if (!$category) {
            return redirect()->route('admin.categories.index')->with('message', 'Không tìm thấy category cần sửa.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sport_name' => 'required|string|max:255',
        ]);

        // Nếu chưa có slug → tạo lại
        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Categories::where('slug', $slug)->where('id', '!=', $id)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }
        $data['slug'] = $slug;

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('message', 'Cập nhật thành công!');
    }

    /**
     * Xóa 1 category.
     */
    public function destroy($id)
    {
        $category = Categories::find($id);
        if (!$category) {
            return redirect()->route('admin.categories.index')->with('message', 'Không tìm thấy category cần xóa.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('message', 'Xóa thành công!');
    }

    /**
     * Trả full danh sách categories + products cho khách hàng (Có redis)
     */
  
    public function customer_index(Request $request)
    {
        
        // \Log::info('CACHE DRIVER: ' . config('cache.default'));

        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 10);

        
        $cacheKey = "categories_page_{$page}_per_{$perPage}";

        
        $cacheDuration = 600;

        $start = microtime(true);

        
        if (Cache::has($cacheKey)) {
            $categories = Cache::get($cacheKey);
            $cacheStatus = 'HIT';
        } else {
            $categories = Categories::with('products')->paginate($perPage);
            Cache::put($cacheKey, $categories, $cacheDuration);
            $cacheStatus = 'MISS';
        }

        // 🧭 Tính thời gian xử lý (ms)
        $elapsedMs = round((microtime(true) - $start) * 1000, 2);

        // 🔙 Trả JSON gồm data + metadata
        return response()->json([
            'metadata' => [
                'page' => (int) $page,
                'per_page' => (int) $perPage,
                'cache_status' => $cacheStatus,
                'query_time_ms' => $elapsedMs,
                'cached_key' => $cacheKey,
            ],
            'data' => $categories,
        ]);
    }


    public function customer_showById($id){
        $cacheKey = "categories_{$id}_products";
        $products = Cache::remember($cacheKey,600,function() use ($id){

            return Products::where('category_id',$id)->get();
        });


        return response()->json($products);
    }

    public function customer_showBySlug($slug){
        $cacheKey = "category_{$slug}_products";
        $products = Cache::remember($cacheKey,600,function() use ($slug){
            $category = Categories::where('slug',$slug)->first();
            if(!$category){
                return null;
            }
            return Products::where('category_id',$category->id)->get();
        });
        return response()->json($products);
    }
}