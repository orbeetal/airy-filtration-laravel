<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentCategoryResource;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;

class EquipmentCategoryController extends Controller
{
    public function index()
    {
        $categories = EquipmentCategory::query()
            ->get();

        return EquipmentCategoryResource::collection($categories);
    }

    public function streamImage($id)
    {
        $category = EquipmentCategory::select('image')->findOrFail($id);

        $imageData = $this->getImageData($category->image);
        
        return $imageData
            ? response($imageData)->header('Content-Type', 'image/webp')
            : abort(404);
    }
}
