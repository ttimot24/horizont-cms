<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserRole extends Model
{
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'rights',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'id');
    }

    /**
     * Accessor for rights
     */
    public function getRightsAttribute(): array
    {
        return json_decode($this->attributes['rights'], true) ?? [];
    }

    /**
     * Mutator for rights
     */
    public function setRightsAttribute(?array $value): void
    {
        $this->attributes['rights'] = json_encode($value);
    }

    public function addRight($right): void
    {
        $all_rights = $this->getRightsAttribute();
        array_push($all_rights, $right);
        $this->setRightsAttribute($all_rights);
    }

    public function isAdminRole(): bool
    {
        $roles = $this->getRightsAttribute();

        return $roles ? in_array('admin_area', $roles) : false;
    }
}
