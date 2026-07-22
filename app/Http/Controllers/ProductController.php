<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Product::class, 'product');
    }

    public function index(Request $request): View
    {
        $query = Product::query();

        if ($request->filled('category')) {
            $query->where('category', 'like', '%'.$request->string('category').'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $products = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'filters' => $request->only(['category', 'status']),
        ]);
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
        ]);

        $product = Product::create([
            'category' => $validated['category'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'active',
        ]);

        ActivityLogger::log($request->user(), 'created', 'product', $product->id, $product->only(['category', 'name', 'status']), $product->name);

        return redirect()->route('products.index')->with('status', 'Product created.');
    }

    public function show(Product $product): View
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $product->update($validated);

        ActivityLogger::log($request->user(), 'updated', 'product', $product->id, $product->only(['category', 'name', 'status']), $product->name);

        return redirect()->route('products.show', $product)->with('status', 'Product updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        ActivityLogger::log(request()->user(), 'deleted', 'product', $product->id, $product->only(['category', 'name', 'status']), $product->name);
        $product->delete();

        return redirect()->route('products.index')->with('status', 'Product deleted.');
    }
}
