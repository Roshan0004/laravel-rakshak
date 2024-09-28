<?php

namespace Roshp\LaravelRakshak\Services;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Roshp\LaravelRakshak\Models\Role;

class RoleAssignment {
     protected $model;
    protected $roles;
    protected $attributes = [
        'valid_from' => null,
        'valid_till' => null,
        'daily_start_time' => null,
        'daily_end_time' => null,
    ];

    public function __construct(Model $model, $roles)
    {
        $this->model = $model;
        $this->roles = $this->prepareRoles($roles);
    }

    // Set valid_from attribute
    public function validFrom($date)
    {
        $this->attributes['valid_from'] = $date ?? now();
        return $this;
    }

    // Set valid_till attribute
    public function validTill($date)
    {
        $this->attributes['valid_till'] = $date;
        return $this;
    }

    // Set daily_start_time attribute
    public function dailyStartTime($time)
    {
        $this->attributes['daily_start_time'] = $time ?? '00:00:00'; // default to full day if null
        return $this;
    }

    // Set daily_end_time attribute
    public function dailyEndTime($time)
    {
        $this->attributes['daily_end_time'] = $time ?? '23:59:59'; // default to full day if null
        return $this;
    }

    // Save the roles with the specified attributes
    public function save()
    {
        foreach ($this->roles as $role) {
            // If valid_till is null, set as infinite
            if (is_null($this->attributes['valid_till'])) {
                $this->attributes['valid_till'] = now()->addCentury(); // a large time span
            }

            // Attach the role with the specified attributes
            $this->model->roles()->attach($role->id, $this->attributes);
        }
    }

    // Helper method to prepare roles (for string, array, model, or collection)
    protected function prepareRoles($roles)
    {
        if (is_string($roles)) {
            return collect([Role::where('slug', $roles)->firstOrFail()]);
        } elseif (is_array($roles)) {
            return Role::whereIn('slug', $roles)->get();
        } elseif ($roles instanceof Role) {
            return collect([$roles]);
        }

        return $roles instanceof Collection ? $roles : collect();
    }
}