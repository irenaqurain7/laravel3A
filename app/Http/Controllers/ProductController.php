<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

use Illuminate\contracts\View\View;

use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{

     public function index() : View
    {
        //ini coding untuk ambil data ke model yaang namanya Product
        $products = Product::latest()->paginate(10);

        //ini coding menuju ke interface dengan membawa data
        return view('products.index', compact('products'));
    }

    public function create() : View
    {
        #coding menuju tampilan tambahan form tambah produk
        return view("products.tambahproduk");
    }

        public function store(Request $request): RedirectResponse
    {
        //ini untuk membuat validasi form
        $request->validate([
            'txtnama' => 'required',
            'txtdeskripsi' => 'required|min:5',
            'txtstok' => 'required|numeric',
            'txtharga' => 'required|numeric'
        ]);
        
        //ini coding simpan data
        Product::create([
            'title' => $request->txtnama,
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok
        ]);

        return redirect()->route('products.index');
    }

    public function edit(string $id) : View
    {
        //ini coding untuk ambil data ke model berdasarkan id (primer key)
        $products = Product::findOrFail($id);

        //ini coding menuju interface sa,bil membawa data yang didapat berdasarkan id
        return view('products.editproduk', compact('products'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        //ini untuk membuat validasi form
        $request->validate([
            'txtnama' => 'required|min:3',
            'txtdeskripsi' => 'required|min:5',
            'txtstok' => 'required|numeric',
            'txtharga' => 'required|numeric'
        ]);

        //cari dulu data yang mau di edit ada atau tidak berdasarkan id (primer key)
        $products = Product::findOrFail($id);


         //ini coding simpan data
        $Product->update([
            'title' => $request->txtnama,
            'description' => $request->txtdeskripsi,
            'price' => $request->txtharga,
            'stock' => $request->txtstok
        ]);

        return redirect()->route('products.index');
    }

    public function destroy(string $id): RedirectResponse
    {
       $products = Product::findOrFail($id);
       
       $products->delete();

       return redirect()->route('products.index');
    }
}
