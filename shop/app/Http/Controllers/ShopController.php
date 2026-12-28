<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    // The home page: all products, or the ones that match a category or a search
    public function index(Request $request)
    {
        $category = $request->string('category')->limit(50, '')->toString();
        $search = $request->string('search')->trim()->limit(50, '')->toString();

        $products = DB::table('products')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->select('products.*', 'categories.name as category')
            ->when($category, fn ($q) => $q->where('categories.slug', $category))
            ->when($search, fn ($q) => $q->where('products.name', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->orderBy('products.id')
            ->get();

        return view('home', [
            'products' => $products,
            'categories' => DB::table('categories')->orderBy('id')->get(),
            'category' => $category,
            'search' => $search,
        ]);
    }

    public function show(string $slug)
    {
        $product = DB::table('products')->where('slug', $slug)->first();
        abort_unless($product, 404);

        return view('product', ['product' => $product]);
    }

    // Shows which server answered and how it talks to the database.
    // Reload it to see the load balancer send you to another copy
    public function status()
    {
        $cipher = DB::selectOne("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->Value;

        return view('status', ['rows' => [
            'This page came from' => gethostname(),
            'PHP version' => PHP_VERSION,
            'Database' => 'MySQL '.DB::selectOne('SELECT VERSION() AS v')->v,
            'Connection to the database' => $cipher ? 'Encrypted' : 'Not encrypted',
            'Products in the database' => DB::table('products')->count(),
            'Orders in the database' => DB::table('orders')->count(),
        ]]);
    }
}
