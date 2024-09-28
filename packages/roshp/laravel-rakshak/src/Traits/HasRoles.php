<?php

namespace Roshp\LaravelRakshak\Traits;

use Roshp\LaravelRakshak\Models\ModelHasRole;
use Roshp\LaravelRakshak\Models\Role;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait HasRoles {

    /**
     * A model may have multiple roles.
     */
    public function roles(): MorphToMany
    {
        /** @var \Illuminate\Database\Eloquent\Model $this */
        return $this->morphToMany(Role::class, 'model', 'model_has_roles', 'model_id', 'role_id')
            ->using(ModelHasRole::class)
            ->withTimestamps();
    }
}