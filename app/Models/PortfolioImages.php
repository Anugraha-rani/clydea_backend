<?php

namespace App\Models;
use App\Models\Portfolio;

use Illuminate\Database\Eloquent\Model;

class PortfolioImages extends Model
{
    protected $guarded = [];

    public function portfolio(){
        return $this->belongsTo(Portfolio::class);
    }
}
