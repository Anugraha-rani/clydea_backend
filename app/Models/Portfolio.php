<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Service;
use App\Models\Category;
use App\Models\PortfolioImages;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Portfolio extends Model
{
   protected $guarded = [];

   protected $casts = [
        'completed_date' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function service(){
        return $this->belongsTo(Service::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function images(){
        return $this->hasMany(PortfolioImages::class) ->orderBy('display_order');
    }
}
