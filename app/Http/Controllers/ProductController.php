<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function apiData()
    {
        $products = Product::orderBy('id', 'asc')->get();
        return response()->json($products);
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
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'name'        => 'required|min:3',
            'description' => 'required|min:5',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        // Upload image ke storage/app/public/products
        $image = $request->file('image');
        $image->storeAs('products', $image->hashName(), 'public');

        // Simpan data produk ke database
        Product::create([
            'image'       => $image->hashName(),
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'stock'       => $request->stock,
        ]);

        return redirect()->route('products.index')->with(['success' => 'Data Produk Berhasil Disimpan!']);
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
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'image'       => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'name'        => 'required|min:3',
            'description' => 'required|min:5',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            // Upload image baru
            $image = $request->file('image');
            $image->storeAs('products', $image->hashName(), 'public');

            // Hapus image lama jika ada
            if ($product->image) {
                Storage::disk('public')->delete('products/' . $product->image);
            }

            // Update produk dengan gambar baru
            $product->update([
                'image'       => $image->hashName(),
                'name'        => $request->name,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        } else {
            // Update produk tanpa mengganti gambar
            $product->update([
                'name'        => $request->name,
                'description' => $request->description,
                'price'       => $request->price,
                'stock'       => $request->stock,
            ]);
        }

        return redirect()->route('products.index')->with(['success' => 'Data Produk Berhasil Diubah!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            Storage::disk('public')->delete('products/' . $product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Produk Berhasil Dihapus!'
        ]);
    }
}