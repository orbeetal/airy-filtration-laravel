<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryProductController extends Controller
{
    const WITH_SUBCATEGORIES_PRODUCTS = false;

    public function categoryProducts(Request $request, $category_slug)
    {
        $skip = (int) ($request->skip ?? 0);
        $take = (int) ($request->take ?? 100);

        $category = Category::query()
            ->with('subcategories')
            ->where('slug', $category_slug)
            ->first();

        if(!$category) {
            return [
                'total'     => 0,
                'skip'      => $skip,
                'take'      => $take,
                'category'  => (object) [],
                'products'  => (array) [],
            ];
        }

        $category_ids = self::WITH_SUBCATEGORIES_PRODUCTS && $category->parent_id === 0
            ? $category->subcategories()->pluck('id')->push($category->id)->toArray()
            : [$category->id];

        $query = Product::query()
            ->whereIn('category_id', $category_ids);

        $total = $query->count();

        if($total > 0) {
            // return
            $products = $query
                ->select([
                    'id', 
                    'slug',
                    'name',
                    'photos',
                    'description',
                    'updated_at',
                ])
                ->orderBy('id')
                ->skip($skip)
                ->take($take)
                ->get();
        }

        return [
            'total'     => $total,
            'skip'      => $skip,
            'take'      => $take,
            'category'  => CategoryResource::make($category),
            'products'  => $total ? ProductResource::collection($products) : [],
        ];
    }
}
