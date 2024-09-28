<?php

namespace Roshp\LaravelRakshak;

class Rakshak
{
    // Your main logic for managing roles, permissions, etc.
    public function assignRole(\Illuminate\Database\Eloquent\Model $model, string | \Roshp\LaravelRakshak\Models\Role $role)
    {
        // Logic to assign a role to a model
    }

    public function checkPermission(\Illuminate\Database\Eloquent\Model $model, string | \Roshp\LaravelRakshak\Models\Role $role)
    {
        // Logic to check permissions
    }
}