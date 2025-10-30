<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Office extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'organization_id',
        'office_type',
        'address',
        'contact_details',
        'is_active',
    ];

    protected $casts = [
        'address' => 'array',
        'contact_details' => 'array',
        'is_active' => 'boolean',
    ];

    // Organization relationship
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    // Warehouses relationship
    public function warehouses(): HasMany
    {
        return $this->hasMany(Warehouse::class);
    }

    // Business locations relationship
    public function businessLocations(): HasMany
    {
        return $this->hasMany(BusinessLocation::class);
    }

    // Users working at this office
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // Check if this is headquarters
    public function isHeadquarters(): bool
    {
        return $this->office_type === 'headquarters';
    }

    // Check if this is a branch office
    public function isBranch(): bool
    {
        return $this->office_type === 'branch';
    }
}
