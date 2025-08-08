<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use SoftDeletes, InteractsWithMedia;

    protected $fillable = ['restaurant_id','name','description','is_active'];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function units()
    {
        return $this->hasMany(ProductUnit::class);
    }

    public function branches()
    {
        return $this->belongsToMany(Branch::class)
                    ->withPivot('is_active')
                    ->withTimestamps();
    }

     
}
