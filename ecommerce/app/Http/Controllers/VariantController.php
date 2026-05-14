<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Models\Product;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($productId)
    {
        $product = Product::findOrFail($productId);
        $variants = $product->variants;
        return view('variants.index', ['product' => $product, 'variants' => $variants]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($productId)
    {
        $product = Product::findOrFail($productId);
        return view('variants.form', [
            'title' => 'Tambah',
            'product' => $product,
            'variant' => new Variant(),
            'route' => route('variants.store', $productId),
            'method' => 'POST',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        $validated = $request->validate([
            'name' => 'required|min:3',
            'description' => 'required|min:5',
            'processor' => 'required|min:3',
            'memory' => 'required|min:2',
            'storage' => 'required|min:3',
        ]);

        $validated['product_id'] = $productId;
        Variant::create($validated);

        return redirect()->route('variants.index', $productId)->with('success', 'Variant berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Variant $variant)
    {
        return view('variants.show', compact('variant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($productId, $variantId)
    {
        $product = Product::findOrFail($productId);
        $variant = Variant::findOrFail($variantId);

        return view('variants.form', [
            'title' => 'Edit',
            'product' => $product,
            'variant' => $variant,
            'route' => route('variants.update', [$productId, $variantId]),
            'method' => 'PUT',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $productId, $variantId)
    {
        $variant = Variant::findOrFail($variantId);

        $validated = $request->validate([
            'name' => 'required|min:3',
            'description' => 'required|min:5',
            'processor' => 'required|min:3',
            'memory' => 'required|min:2',
            'storage' => 'required|min:3',
        ]);

        $variant->update($validated);

        return redirect()->route('variants.index', $productId)->with('success', 'Variant berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($productId, $variantId)
    {
        $variant = Variant::findOrFail($variantId);
        $variant->delete();
        return redirect()->route('variants.index', $productId)->with('success', 'Variant berhasil dihapus');
    }
}
