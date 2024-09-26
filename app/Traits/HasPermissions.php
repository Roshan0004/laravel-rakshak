<?php

namespace App\Traits;

use App\Models\Permission;

trait HasPermissions {
    public function permissions()
    {
        /** @var \Illuminate\Database\Eloquent\Model $this */
        return $this->morphMany(Permission::class, 'model');
    }
}