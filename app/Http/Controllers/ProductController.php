<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\File;

class ProductController extends Controller {
    public function index() {
        if(auth()->user()->role != 'admin') abort(403);
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create() { 
        if(auth()->user()->role != 'admin') abort(403);
        return view('admin.products.create'); 
    }

    public function store(Request $request) {
        $request->validate(['nama'=>'required', 'deskripsi'=>'required', 'stok'=>'required|numeric', 'gambar'=>'required|image|mimes:jpeg,png,jpg,webp|max:2048']);
        $nama_gambar = time().'.'.$request->gambar->extension();  
        $request->gambar->move(public_path('images'), $nama_gambar);

        Product::create(['nama' => $request->nama, 'deskripsi' => $request->deskripsi, 'stok' => $request->stok, 'gambar' => $nama_gambar]);
        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id) {
        if(auth()->user()->role != 'admin') abort(403);
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id) {
        $product = Product::findOrFail($id);
        $data = $request->validate(['nama'=>'required', 'deskripsi'=>'required', 'stok'=>'required|numeric', 'gambar'=>'image|mimes:jpeg,png,jpg,webp|max:2048']);
        
        if($request->hasFile('gambar')){
            if(File::exists(public_path('images/'.$product->gambar))) File::delete(public_path('images/'.$product->gambar));
            $nama_gambar = time().'.'.$request->gambar->extension();  
            $request->gambar->move(public_path('images'), $nama_gambar);
            $data['gambar'] = $nama_gambar;
        }
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);
        if(File::exists(public_path('images/'.$product->gambar))) File::delete(public_path('images/'.$product->gambar));
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
    }
}