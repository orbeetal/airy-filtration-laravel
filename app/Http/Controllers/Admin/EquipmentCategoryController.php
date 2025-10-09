<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // return
        $categories = EquipmentCategory::query()
            ->withCount('equipments')
            // ->latest()
            ->get();

        return view("admin.equipment-categories.index", compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = new EquipmentCategory();

        return view("admin.equipment-categories.create", compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return $request;

        $category = EquipmentCategory::create(
            $this->getValidatedData($request)
            + $this->getPhotoData($request, 1920, 600)
        );

        return to_route('dashboard.equipment-categories.index', [
                'category' => $category->id
            ])
            ->with([
                'message' => 'Data created successfully.',
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(EquipmentCategory $equipmentCategory)
    {
        return to_route('dashboard.equipment-categories.index', [
            'category' => $equipmentCategory->id, 
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EquipmentCategory $equipmentCategory)
    {
        return view("admin.equipment-categories.edit", [
            'category' => $equipmentCategory
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EquipmentCategory $equipmentCategory)
    {
        // return $request;

        // return $this->getValidatedData($request, $equipmentCategory->id);

        $equipmentCategory->update(
            $this->getValidatedData($request, $equipmentCategory->id)
            + $this->getPhotoData($request, 1920, 600)
        );

        // return $equipmentCategory;

        return to_route('dashboard.equipment-categories.index', [
                'category' => $equipmentCategory->id
            ])
            ->with([
                'message' => 'Data updated successfully.',
            ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EquipmentCategory $equipmentCategory)
    {
        // return $equipmentCategory;

        if($equipmentCategory->equipments()->count() == 0) {
            $message = 'Successfully delete "' . $equipmentCategory->name . '"';
            $equipmentCategory->delete();
        }

        return to_route('dashboard.equipment-categories.index')->with([
            'message' => $message ?? '',
        ]);
    }

    protected function getValidatedData($request, $id = '')
    {
        return $request->validate([
            "name" => "required|string",
            "slug" => [
                'required',
                Rule::unique('categories')->ignore($id),
            ],
        ]);
    }
}
