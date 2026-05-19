<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name','slug',];
    public $timestamps = false;
    public function products() : Hasmany
    {
        return $this->hasMany(Product::class);
    }

    public function metadata() : HasMany
    {
        return $this->hasMany(CategoryMetadata::class);
    }
}
