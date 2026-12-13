<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Halaman katalog: bisa difilter lewat ?kategori= dan dicari lewat ?q=
     */
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        if (! in_array($kategori, array_keys(Product::CATEGORIES), true)) {
            $kategori = null;
        }

        $products = Product::query()
            ->when($kategori, fn ($query) => $query->where('category', $kategori))
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;
                $query->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', compact('products', 'kategori'));
    }

    /**
     * Halaman detail satu produk.
     */
    public function show(Product $product)
    {
        return view('catalog.show', compact('product'));
    }
}