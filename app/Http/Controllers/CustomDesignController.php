<?php

namespace App\Http\Controllers;

use App\Models\CustomDesign;
use App\Models\Product;
use Illuminate\Http\Request;

class CustomDesignController extends Controller
{
    public function create()
    {
        $products = Product::orderBy('name')->get();
        $designs = CustomDesign::where('user_id', auth()->id())->latest()->get();

        return view('designs.create', compact('products', 'designs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'  => ['nullable', 'exists:products,id'],
            'design_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ]);

        $path = $request->file('design_file')->store('designs', 'public');

        $design = CustomDesign::create([
            'user_id'     => auth()->id(),
            'product_id'  => $validated['product_id'] ?? null,
            'design_path' => $path,
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'pending',
        ]);

        return redirect()->route('designs.show', $design)->with('success', 'Desain berhasil diunggah.');
    }

    public function show(CustomDesign $customDesign)
    {
        $user = auth()->user();
        abort_unless($user->role === 'admin' || $customDesign->user_id === $user->id, 403);

        return view('designs.show', compact('customDesign'));
    }

    public function index()
    {
        $designs = CustomDesign::with(['user', 'product'])->latest()->get();

        return view('admin.designs.index', compact('designs'));
    }
}