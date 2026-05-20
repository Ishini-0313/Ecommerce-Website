<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    protected $fillable = [
        'product_title',
        'product_description',
        'product_keywords',
        'category_id',
        'brand_id',
        'product_image1',
        'product_image2',
        'product_image3',
        'product_price' //date,status
    ];

    public function category(){
        return $this->belongsTo(categories::class);
    }

    public function brand(){
        return $this->belongsTo(brands::class);
    }
}
