<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Portfolio;

class Category extends Model
{
   protected $guarded = [];

   protected $casts = [
        'is_active' => 'boolean',
    ];

    public function portfolios(){
        return $this->hasmany(Portfolio::class);
    }
}
