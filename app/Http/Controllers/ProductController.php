<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = [];
        // Looping untuk bikin 20 data produk
        for ($i = 1; $i <= 20; $i++) {
            $products[] = [
                'id' => $i,
                'name' => 'Produk ' . $i,
                'description' => 'Ini deskripsi untuk produk ' . $i,
                'price' => 50000 // Harga disamakan agar simpel
            ];
        }

        return view('products.list', compact('products'));
    }

    public function create()
    {
        return view('products.form');
    }

    public function store(Request $request)
    {
        return redirect()->route('products');
    }

    public function show($id)
    {
        return "Detail produk " . $id;
    }

    public function edit($id)
    {
        return "Edit produk " . $id;
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('products');
    }
}
