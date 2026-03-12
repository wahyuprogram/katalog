<?php

namespace App\Http\Controllers;
use App\Models\Product;

class KatalogController extends Controller {
    public function index() {
        $products = Product::all();
        return view('katalog.index', compact('products'));
    }
    public function show($id) {
        $product = Product::with('comments.replies.user', 'comments.user')->findOrFail($id);
        return view('katalog.show', compact('product'));
    }
}