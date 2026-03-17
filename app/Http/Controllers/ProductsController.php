<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;


class ProductsController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function home()
    {
        $products = Products::all();
        
        // Lấy 10 sản phẩm nổi bật từ Redis
        $slugs = Redis::zrevrange('hot_products', 0, 9, 'WITHSCORES');
        $hotProducts = [];
        if (!empty($slugs)) {
            $productSlugs = array_keys($slugs);
            $hotProducts = Products::whereIn('slug', $productSlugs)
                ->with('category')
                ->get()
                ->sortBy(function($product) use ($slugs) {
                    return array_search($product->slug, array_keys($slugs));
                });
        } else {
            // Nếu chưa có dữ liệu trong Redis, lấy 10 sản phẩm mới nhất
            $hotProducts = Products::latest()->take(10)->get();
        }

        // Lấy 4 sản phẩm cuối cùng
        $lastProducts = Products::orderBy('id', 'desc')
            ->take(4)
            ->get();
        
        
            
        return view('home', compact('products', 'hotProducts', 'lastProducts'));
    }
    
    public function buildProductQuery(Request $request)
    {
        $query = Products::with('category')
            ->withSum('orderItems as sold_quantity', 'quantity');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        switch ($request->get('sort')) {
            case 'price_asc':  $query->orderBy('price', 'asc'); break;
            case 'price_desc': $query->orderBy('price', 'desc'); break;
            case 'quantity_asc': $query->orderBy('quantity', 'asc'); break;
            case 'quantity_desc': $query->orderBy('quantity', 'desc'); break;
            case 'sold_desc': $query->orderBy('sold_quantity', 'desc'); break;
            case 'sold_asc': $query->orderBy('sold_quantity', 'asc'); break;
            default: $query->orderBy('id', 'asc'); break;
        }

        return $query;
    }


    public function index(Request $request)
    {
        $categories = Categories::all();
        $query = $this->buildProductQuery($request);
        $products = $query->paginate(10)->appends($request->query());

        return view('ListProducts', compact('products', 'categories'));
    }



    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        return view('products.index');
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0'
        ]);

    $product = new Products();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->quantity = $request->quantity;

        // Handle image uploads
        if ($request->hasFile('images')) {
            $imageNames = [];
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/products', $imageName);
                $imageNames[] = $imageName;
            }
            $product->images = json_encode($imageNames);
        }

        $product->save();
        $this->clearProductCache();
        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }


    /**
     * Show the form for editing the specified product.
     */
    public function edit(Products $product)
    {
        $categories = Categories::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Products $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0'
        ]);

        $product->name = $request->name;
        $product->slug = Str::slug($request->name);
        $product->description = $request->description;
        $product->category_id = $request->category_id;
        // optional price/quantity
        if ($request->has('price')) {
            $product->price = $request->price;
        }
        if ($request->has('quantity')) {
            $product->quantity = $request->quantity;
        }

        // Handle image uploads
        if ($request->hasFile('images')) {
            $imageNames = [];
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/products', $imageName);
                $imageNames[] = $imageName;
            }
            $product->images = json_encode($imageNames);
        }

        $product->save();

        $this->clearProductCache();
        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Products $product)
    {
        // Delete associated images from storage if they exist
        if (!empty($product->images)) {
            $images = json_decode($product->images);
            if ($images != null) {
                foreach ($images as $image) {
                    Storage::delete('public/products/' . $image);
                }
            }           
        }

        $product->delete();


        $this->clearProductCache();
        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

//    public function customer_index(Request $request)
//     {
//         $categoryId = $request->query('category_id');
//         $sort       = $request->query('sort', 'id_asc');
//         $page       = $request->query('page', 1);

//         // Tạo cache key động
//         $cacheKey = "products:cate_{$categoryId}_sort_{$sort}_page_{$page}";

//         // Cache trong 10 phút (600 giây)
//         $data = Cache::tags(['products'])->remember($cacheKey, 600, function () use ($categoryId, $sort) {
//             $query = Products::with('category');

//             if (!empty($categoryId)) {
//                 $query->where('category_id', $categoryId);
//             }

//             switch ($sort) {
//                 case 'id_asc':    $query->orderBy('id', 'asc'); break;
//                 case 'id_desc':   $query->orderBy('id', 'desc'); break;
//                 case 'name_asc':  $query->orderBy('name', 'asc'); break;
//                 case 'name_desc': $query->orderBy('name', 'desc'); break;
//                 case 'price_asc': $query->orderBy('price', 'asc'); break;
//                 case 'price_desc':$query->orderBy('price', 'desc'); break;
//                 default:          $query->orderBy('id', 'asc'); break;
//             }

//             return $query->paginate(10);
//         });

//         // Dữ liệu trả về JSON
//         return response()->json([
//             'status' => 'success',
//             'message' => 'Products loaded successfully',
//             'data' => $data
//         ]);
//     }

public function customer_index(Request $request)
{
    $categoryId = $request->query('category_id');
    $sort       = $request->query('sort', 'id_asc');
    $page       = $request->query('page', 1);
    $keyword    = $request->query('keyword', '');

    // Tạo cache key động (bao gồm keyword)
    $cacheKey = "products:cate_{$categoryId}_sort_{$sort}_page_{$page}_kw_" . md5($keyword);

    // Cache trong 10 phút
    $data = Cache::tags(['products'])->remember($cacheKey, 600, function () use ($categoryId, $sort, $keyword) {
        $query = Products::with('category');

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if (!empty($keyword)) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        switch ($sort) {
            case 'id_asc':    $query->orderBy('id', 'asc'); break;
            case 'id_desc':   $query->orderBy('id', 'desc'); break;
            case 'name_asc':  $query->orderBy('name', 'asc'); break;
            case 'name_desc': $query->orderBy('name', 'desc'); break;
            case 'price_asc': $query->orderBy('price', 'asc'); break;
            case 'price_desc':$query->orderBy('price', 'desc'); break;
            default:          $query->orderBy('id', 'asc'); break;
        }

        return $query->paginate(10);
    });

    return response()->json([
        'status' => 'success',
        'message' => 'Products loaded successfully',
        'data' => $data
    ]);
}


        public function customer_show($categorySlug, $productSlug)
    {
        $cacheKey = "product_detail_{$categorySlug}_{$productSlug}";

        $cacheDuration = 600;

        $startTime = microtime(true);

        $cached = true;
        $product = Cache::tags(['product_detail'])->remember($cacheKey, $cacheDuration, function () use ($categorySlug, $productSlug, &$cached) {
            $cached = false; // nếu chạy query nghĩa là chưa có cache
            return Products::whereHas('category', function ($query) use ($categorySlug) {
                    $query->where('slug', $categorySlug);
                })
                ->where('slug', $productSlug)
                ->with('category')
                ->first();
        });

        $queryTime = round((microtime(true) - $startTime) * 1000, 2); // ms

        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Product not found',
                'metadata' => [
                    'cache_status' => $cached ? 'HIT' : 'MISS',
                    'query_time_ms' => $queryTime,
                    'cached_key' => $cacheKey,
                ]
            ], 404);
        }

        // Tăng số lượt xem trong Redis ZSET
        Redis::zincrby('hot_products', 1, $productSlug);
        
        // Lấy số lượt xem hiện tại
        $viewCount = Redis::zscore('hot_products', $productSlug);

        return response()->json([
            'status' => 'success',
            'message' => 'Product loaded successfully',
            'metadata' => [
                'cache_status' => $cached ? 'HIT' : 'MISS',
                'query_time_ms' => $queryTime,
                'cached_key' => $cacheKey,
                'cache_ttl_sec' => $cacheDuration,
                'view_count' => (int)$viewCount
            ],
            'data' => $product,
        ]);
    }

      /**
     * Show the product details page
     */
    public function customer_showProductDetail($categorySlug, $productSlug)
    {
        // Tăng số lượt xem trong Redis ZSET ngay khi người dùng xem trang chi tiết
        Redis::zincrby('hot_products', 1, $productSlug);
        
        return view('product_show', compact('categorySlug', 'productSlug'));
    }

    private function clearProductCache()
    {
        Cache::tags(['products', 'product_detail'])->flush();
    }

    /**
     * Tăng số lượt xem và trả về chi tiết sản phẩm
     */
    public function show($categorySlug = null, $productSlug = null)
    {
        $startTime = microtime(true);
        $cached = true;

        // Xác định slug từ tham số
        $slug = $productSlug ?? $categorySlug;

        if ($slug != null) {
            $product = Cache::remember("product:{$slug}", 600, function() use ($slug, &$cached) {
                $cached = false;
                // Tìm sản phẩm bằng slug
                $query = Products::with('category');
                
                // Nếu có categorySlug, thêm điều kiện tìm theo category
                if ($productSlug !== null) {
                    $query->whereHas('category', function($q) use ($categorySlug) {
                        $q->where('slug', $categorySlug);
                    });
                    $query->where('slug', $productSlug);
                } else {
                    $query->where('slug', $slug);
                }
                
                return $query->firstOrFail();
            });
        } else {
            abort(404);
        }

        // Tăng số lượt xem trong Redis ZSET
        Redis::zincrby('hot_products', 1, $product->slug);
        
        // Lấy số lượt xem hiện tại
        $viewCount = Redis::zscore('hot_products', $product->slug);

        $queryTime = round((microtime(true) - $startTime) * 1000, 2);

        return response()->json([
            'status' => 'success',
            'message' => 'Product loaded successfully',
            'metadata' => [
                'cache_status' => $cached ? 'HIT' : 'MISS',
                'query_time_ms' => $queryTime,
                'view_count' => (int)$viewCount,
                'cache_key' => "product:{$slug}",
                'cache_ttl_sec' => 600
            ],
            'data' => $product
        ]);
    }

    /**
     * Lấy danh sách 10 sản phẩm được xem nhiều nhất
     */
    public function getHotProducts()
    {
        $startTime = microtime(true);

        // Lấy 10 sản phẩm có điểm cao nhất từ ZSET
        $slugs = Redis::zrevrange('hot_products', 0, 9, 'WITHSCORES');
        
        // Chuyển đổi thành mảng [slug => views]
        $productViews = [];
        foreach ($slugs as $slug => $views) {
            $productViews[$slug] = (int)$views;
        }

        // Lấy thông tin sản phẩm từ database
        $products = Products::whereIn('slug', array_keys($productViews))
            ->with('category')
            ->get();

        // Sắp xếp sản phẩm theo thứ tự lượt xem
        $sortedProducts = $products->sortByDesc(function ($product) use ($productViews) {
            return $productViews[$product->slug];
        })->values();

        $queryTime = round((microtime(true) - $startTime) * 1000, 2);

        return response()->json([
            'status' => 'success',
            'message' => 'Hot products loaded successfully',
            'metadata' => [
                'query_time_ms' => $queryTime,
                'total_products' => count($sortedProducts),
                'views_data' => $productViews
            ],
            'data' => $sortedProducts
        ]);
    }
}