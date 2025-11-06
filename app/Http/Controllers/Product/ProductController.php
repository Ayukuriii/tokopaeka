<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function list()
    {
        $page = (int) request()->query('page', 1);
        $perPage = 12; // Optimized: 12 items per page for better grid layout
        $query = request()->query('q', '');
        $category = request()->query('category', '');

        $productsQuery = Product::where('status', 'active');

        // Search functionality
        if (!empty($query)) {
            $productsQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('category', 'like', "%{$query}%");
            });
        }

        // Category filter
        if (!empty($category)) {
            $productsQuery->where('category', $category);
        }

        $products = $productsQuery->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        // Transform data for frontend
        $transformedData = $products->getCollection()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category,
                'description' => $product->description,
                'short_description' => mb_substr($product->description, 0, 80) . (mb_strlen($product->description) > 80 ? '...' : ''),
                'price' => (float) $product->price,
                'image_url' => null, // Can be added later if you have image field
            ];
        });

        // Append query parameters to pagination URLs
        $queryParams = request()->only(['q', 'category']);
        $queryParams = array_filter($queryParams); // Remove empty values

        if (!empty($queryParams)) {
            $products->appends($queryParams);
        }

        return response()->json([
            'current_page' => $products->currentPage(),
            'data' => $transformedData,
            'per_page' => $perPage,
            'total' => $products->total(),
            'last_page' => $products->lastPage(),
            'next_page_url' => $products->nextPageUrl(),
            'prev_page_url' => $products->previousPageUrl(),
        ]);
    }

    public function categories()
    {
        $categories = Product::where('status', 'active')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        return response()->json($categories);
    }
}
