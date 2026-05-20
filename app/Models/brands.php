<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class brands extends Model
{
    protected $fillable = ['brand_title'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
