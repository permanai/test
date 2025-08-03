<?php

namespace App\Http\Controllers;


use App\Models\Products;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class ProductsController extends Controller
{
    public function index(Request $request)
    {
        $query = Products::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price') || $request->filled('max_price')) {
            $min = $request->min_price;
            $max = $request->max_price;

            $minIsInteger = is_numeric($min) && floor($min) == $min;
            $maxIsInteger = is_numeric($max) && floor($max) == $max;

            if ($minIsInteger && $maxIsInteger) {
                if ($min !== null) {
                    $query->whereRaw('FLOOR(price) >= ?', [$min]);
                }
                if ($max !== null) {
                    $query->whereRaw('FLOOR(price) <= ?', [$max]);
                }
            } else {
                if ($min !== null) {
                    $query->where('price', '>=', $min);
                }
                if ($max !== null) {
                    $query->where('price', '<=', $max);
                }
            }
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $categories = Products::select('category')->distinct()->pluck('category');

        $data = $query->paginate(20)->appends($request->all());

        return view('admin.products', compact('data','categories'));
    }


    public function apiIndex(Request $request)
    {
        $query = Products::query();
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category); // asumsi kolomnya 'kategori'
        }
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        $limit = (int) $request->get('limit', 20); // default limit 20
        $page = (int) $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        $total = $query->count(); // total data sebelum paginasi
        $data = $query->skip($offset)->take($limit)->get();
        return response()->json([
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'data' => $data,
        ]);
    }
    public function syncFakeStoreProducts()
    {
        $response = Http::get('https://fakestoreapi.com/products');

        if ($response->successful()) {
            $products = $response->json();

            // print_r($products);exit;
            foreach ($products as $item) {
                Products::create(
                    [
                        'title' => $item['title'],
                        'price' => $item['price'],
                        'description' => $item['description'],
                        'category' => $item['category'],
                        'image' => $item['image'],
                    ]
                );
            }

            return redirect('/admin');
        }

        return response()->json(['error' => 'Gagal mengambil data dari API.'], 500);
    }
    
}
