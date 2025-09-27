<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Traits\HasPermissions;
use Spatie\Permission\Traits\RefreshesPermissionCache;

class Role extends \Spatie\Permission\Models\Role implements Auditable
{
    use HasPermissions;
    use RefreshesPermissionCache;
    use \OwenIt\Auditing\Auditable;
    use HasFactory;

    public $tags;

    protected $guarded = ['id'];

    public function roleHasPermissions()
    {
        return $this->hasManyThrough(Permission::class, RoleHasPermissions::class, 'role_id', 'id', 'id', 'permission_id');
    }

    /**
     * @return array
     */
    public function generateTags(): array
    {
        $modelTags = ['roles'];
        //merge defined tags with any additional tags
        if (is_array($this->tags)) {
            return array_merge($modelTags, $this->tags);
        }
        return $modelTags;
    }



    public function getActiveAttribute()
    {
        return $this->status == 'active' ? true : false;
    }

    /**
     * Get the indexable data array for the model.
     *
     * @return array
     */
    public function toSearchableArray()
    {
        return $this->only('name', 'id');

        // $related = $this->user->only('name', 'email');

        // // Customize array...

        // return array_merge($array, $related);
    }


    /**
     * Apply all relevant user filters.
     *
     * @param  Builder     $query
     * @param  RoleFilters $filters
     * @return Builder
     */
    // public function scopeApplyFilters($query, RoleFilters $filters)
    // {
    //     return $filters->apply($query);
    // }


    public function getopentimeAttribute($open_time)
    {
        //don't want the seconds
        return substr($open_time, 0, 5);
    }


    public function getclosetimeAttribute($close_time)
    {
        //don't want the seconds
        return substr($close_time, 0, 5);
    }

    /**
     * Get the Scout engine for the model.
     *
     * @suppress PhanUndeclaredClassReference
     *
     * @return mixed
     */
    // public function searchableUsing()
    // {
    //     return app(MysqlSearchEngine::class);
    // }

    public function permissions(): BelongsToMany
    {
        // select only name and id
        return $this->belongsToMany(
            Permission::class,
            'role_has_permissions',
            'role_id',
            'permission_id'
        )->select('id', 'name');
    }
}
