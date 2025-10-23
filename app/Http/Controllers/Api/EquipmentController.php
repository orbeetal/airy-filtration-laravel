<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\EquipmentCategoryResource;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $skip = (int) ($request->skip ?? 0);
        $take = (int) ($request->take ?? 10);

        $total = Equipment::count();

        if($total > 0) {
            // return
            $equipments = Equipment::query()
                ->select([
                    'id', 
                    'slug',
                    'name',
                    'equipment_category_id',
                    'photos',
                    'description',
                ])
                ->with('equipmentCategory')
                ->skip($skip)
                ->take($take)
                ->get();
        }

        return [
            'total'     => $total,
            'skip'      => $skip,
            'take'      => $take,
            'equipments'  => $total ? EquipmentResource::collection($equipments) : [],
        ];
    }    
    
    public function show($slug)
    {
        $equipment = Equipment::query()
            ->where('slug', $slug)
            ->first();

        return $equipment ? EquipmentResource::make($equipment) : (object) [];
    }

    public function latestEquipments(Request $request)
    {
        // return
        $latestEquipments = Equipment::query()
            ->select([
                'equipments.id', 
                'equipments.slug',
                'equipments.name',
                'equipments.equipment_category_id',
                'equipments.photos',
                'equipments.description',
            ])
            ->with('equipmentCategory')
            ->join(
                DB::raw('(SELECT equipment_category_id, MAX(created_at) as latest_created_at FROM equipments GROUP BY equipment_category_id) as latest'),
                function ($join) {
                    $join->on('equipments.equipment_category_id', '=', 'latest.equipment_category_id')
                        ->on('equipments.created_at', '=', 'latest.latest_created_at');
                }
            )
            ->skip($request->skip ?? 0)
            ->take($request->take ?? 10)
            ->get();
    
        return EquipmentResource::collection($latestEquipments);
    }

    public function categoryEquipments(Request $request, $category_slug)
    {
        $skip = (int) ($request->skip ?? 0);
        $take = (int) ($request->take ?? 10);

        $category = EquipmentCategory::query()
            ->where('slug', $category_slug)
            ->first();

        if(!$category) {
            return [
                'total'     => 0,
                'skip'      => $skip,
                'take'      => $take,
                'category'  => (object) [],
                'equipments'  => (array) [],
            ];
        }

        $query = Equipment::query()
            ->where('equipment_category_id', $category->id);

        $total = $query->count();

        if($total > 0) {
            // return
            $equipments = $query
                ->select([
                    'id', 
                    'slug',
                    'name',
                    'photos',
                    'description',
                ])
                ->skip($skip)
                ->take($take)
                ->get();
        }

        return [
            'total'     => $total,
            'skip'      => $skip,
            'take'      => $take,
            'category'  => EquipmentCategoryResource::make($category),
            'equipments'  => $total ? EquipmentResource::collection($equipments) : [],
        ];
    }

    public function streamPhoto($id, $serial = 1)
    {
        // return
        $equipment = Equipment::findOrFail($id);

        $index = $serial > 0 ? $serial - 1 : 0;

        if (($equipment->photos[$index] ?? null) && strpos($equipment->photos[$index], 'data:image') === 0) {
            $base64String = preg_replace('/^data:image\/\w+;base64,/', '', $equipment->photos[$index]);
            $imageData = base64_decode($base64String);

            return response($imageData, 200)
                ->header('Content-Type', 'image/webp');
        }

        return abort(404);
    }
}
