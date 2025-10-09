<?php

namespace App\Models;

use App\Traits\HasAuthor;
use App\Traits\HasHistories;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Equipment extends Model
{
    use HasFactory, HasAuthor, HasHistories;

    const CATEGORIES = [
        'cleanroom-equipment' => 'Cleanroom Equipment',
        'hvac-equipment' => 'HVAC Equipment',
        'filtration-unit' => 'Filtration Unit',
        'air-purifier' => 'Air Purifier',
    ];

    protected $table = 'equipments';

    protected $guarded = [];

    protected $appends = [
        'photo',
    ];

    protected $casts = [
        "photos" => "array",
        "specifications" => "json",
    ];

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => Str::slug($value, '-'),
        );
    }

    protected function photo(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->photos[0] ?? "",
        );
    }
    
    public function equipmentCategory()
    {
        return $this->belongsTo(EquipmentCategory::class);
    }
}
