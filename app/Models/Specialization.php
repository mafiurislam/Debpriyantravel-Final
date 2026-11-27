<?php

namespace App\Models;

use App\Models\Concerns\HasSliderImages;
use Illuminate\Database\Eloquent\Model;

class Specialization extends Model
{
    use HasSliderImages;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'images' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
