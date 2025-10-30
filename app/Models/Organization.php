<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'description',
        'parent_organization_id',
        'organization_type',
        'contact_details',
        'is_active',
    ];

    protected $casts = [
        'contact_details' => 'array',
        'is_active' => 'boolean',
    ];

    // Self-referencing relationship for parent organization
    public function parentOrganization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'parent_organization_id');
    }

    // Self-referencing relationship for child organizations
    public function childOrganizations(): HasMany
    {
        return $this->hasMany(Organization::class, 'parent_organization_id');
    }

    // Get all descendants recursively
    public function descendants(): HasMany
    {
        return $this->childOrganizations()->with('descendants');
    }

    // Get all ancestors recursively
    public function ancestors()
    {
        $ancestors = collect();
        $organization = $this->parentOrganization;
        
        while ($organization) {
            $ancestors->push($organization);
            $organization = $organization->parentOrganization;
        }
        
        return $ancestors;
    }

    // Offices relationship
    public function offices(): HasMany
    {
        return $this->hasMany(Office::class);
    }

    // Departments relationship
    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
}
