<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetadataValue extends Model
{
    public $incremented = false;
    protected $keyType = 'string';
    protected $table = 'metadata_values';
    protected $fillable = ['id', 'value', 'category_metadata_id',];

    public function categoryMetadata(): BelongsTo
    {
        return $this->belongsTo(CategoryMetadata::class);
    }
   
}
