<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomepageProductController extends Controller
{
    public function edit()
    {
        $products = Product::query()
            ->with('category:id,name')
            ->orderByDesc('is_featured')
            ->orderBy('featured_order')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'category_id',
                'is_featured',
                'featured_order',
            ]);

        return view('admin.products.homepage', compact('products'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'featured_ids' => 'nullable|array',
            'featured_ids.*' => 'integer|exists:products,id',
            'featured_order' => 'nullable|array',
            'featured_order.*' => 'nullable|integer|min:0',
        ]);

        $featuredIds = collect($validated['featured_ids'] ?? [])
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $orders = $validated['featured_order'] ?? [];

        Product::query()->update([
            'is_featured' => false,
            'featured_order' => 0,
        ]);

        foreach ($featuredIds as $index => $id) {
            Product::query()
                ->whereKey($id)
                ->update([
                    'is_featured' => true,
                    'featured_order' => (int) ($orders[$id] ?? ($index + 1)),
                ]);
        }

        return back()->with('message', 'Homepage products updated successfully.');
    }
}
