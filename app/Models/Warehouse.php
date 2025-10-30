<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'office_id',
        'warehouse_type',
        'address',
        'contact_details',
        'storage_capacity',
        'capacity_unit',
        'is_active',
    ];

    protected $casts = [
        'address' => 'array',
        'contact_details' => 'array',
        'storage_capacity' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Office relationship
    public function office(): BelongsTo
    {
        return $this->belongsTo(Office::class);
    }

    // Users working at this warehouse
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Get organization through office
    public function organization()
    {
        return $this->office->organization();
    }
}
