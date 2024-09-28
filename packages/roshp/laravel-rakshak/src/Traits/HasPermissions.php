<?php

namespace Roshp\LaravelRakshak\Traits;

use Roshp\LaravelRakshak\Models\Permission;

trait HasPermissions {
    public function permissions()
    {
        /** @var \Illuminate\Database\Eloquent\Model $this */
        return $this->morphMany(Permission::class, 'model');
    }
}