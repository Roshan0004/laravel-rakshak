<?php

namespace Roshp\LaravelRakshak\Traits;

use Roshp\LaravelRakshak\Models\Action;
use Roshp\LaravelRakshak\Models\Module;
use Roshp\LaravelRakshak\Models\Permission;
use Roshp\LaravelRakshak\Services\PermissionAssignment;

trait HasPermissions {

    /**
     * A model can have multiple permissions.
     */
    public function permissions()
    {
        /** @var \Illuminate\Database\Eloquent\Model $this */
        return $this->morphMany(Permission::class, 'model');
    }

    // Assign permissions with chaining and flexibility
    public function assignPermission($permissions)
    {
        return new PermissionAssignment($this, $permissions);
    }

    // Remove permissions
    public function removePermission($permissions)
    {
        // Prepare the permissions, ensuring they are formatted correctly
        $preparedPermissions = $this->preparePermissions($permissions);

        // Separate permissions into module-only and module-action combinations
        $moduleIds = collect();
        $moduleActionPairs = collect();

        foreach ($preparedPermissions as $permission) {
            if (isset($permission->action)) {
                // If there's an action, treat it as a module-action pair
                $moduleActionPairs->push([
                    'module_id' => $permission->module->id,
                    'action_id' => $permission->action->id,
                ]);
            } else {
                // If no action, treat it as module-only
                $moduleIds->push($permission->module->id);
            }
        }

        // Remove permissions for module-action pairs
        if ($moduleActionPairs->isNotEmpty()) {
            Permission::where('model_id', $this->id)
                ->where('model_type', get_class($this))
                ->where(function ($query) use ($moduleActionPairs) {
                    foreach ($moduleActionPairs as $pair) {
                        $query->orWhere(function ($subQuery) use ($pair) {
                            $subQuery->where('module_id', $pair['module_id'])
                                ->where('action_id', $pair['action_id']);
                        });
                    }
                })
                ->delete();
        }

        // Remove permissions for entire modules (all actions)
        if ($moduleIds->isNotEmpty()) {
            Permission::where('model_id', $this->id)
                ->where('model_type', get_class($this))
                ->whereIn('module_id', $moduleIds)
                ->delete();
        }
    }

    // Remove all permissions from the model
    public function removeAllPermissions()
    {
        // Delete all permissions related to the model
        $this->permissions()->delete();
    }

    // Check if the model has a specific permission
    public function hasPermission($permissions)
    {
        $now = now(); // Get the current datetime

        // Prepare the permissions
        $permissions = $this->preparePermissions($permissions);

        // Eager load the model's permissions once
        $userPermissions = $this->permissions()->get();

        // Filter permissions based on module, action, and time constraints
        foreach ($permissions as $permission) {
            $module = $permission->module;
            $action = $permission->action;

            $hasPermission = $userPermissions->contains(function ($userPermission) use ($module, $action, $now) {
                return $userPermission->module_id === $module->id
                    && (!$action || $userPermission->action_id === $action->id)
                    && ($userPermission->valid_from === null || $userPermission->valid_from <= $now)
                    && ($userPermission->valid_till === null || $userPermission->valid_till >= $now)
                    && ($userPermission->daily_start_time === null || $userPermission->daily_start_time <= $now->format('H:i:s'))
                    && ($userPermission->daily_end_time === null || $userPermission->daily_end_time >= $now->format('H:i:s'));
            });

            if ($hasPermission) {
                return true; // If any permission matches, return true
            }
        }

        return false; // No matching permission found
    }

    // Check if the model has all of the specified permissions
    public function hasAllPermissions($permissions)
    {
        $now = now(); // Get the current datetime

        // Prepare the permissions
        $permissions = $this->preparePermissions($permissions);

        // Eager load the model's permissions once
        $userPermissions = $this->permissions()->get();

        // Filter and count permissions based on module, action, and time constraints
        $matchingPermissions = $permissions->filter(function ($permission) use ($userPermissions, $now) {
            $module = $permission->module;
            $action = $permission->action;

            return $userPermissions->contains(function ($userPermission) use ($module, $action, $now) {
                return $userPermission->module_id === $module->id
                    && (!$action || $userPermission->action_id === $action->id)
                    && ($userPermission->valid_from === null || $userPermission->valid_from <= $now)
                    && ($userPermission->valid_till === null || $userPermission->valid_till >= $now)
                    && ($userPermission->daily_start_time === null || $userPermission->daily_start_time <= $now->format('H:i:s'))
                    && ($userPermission->daily_end_time === null || $userPermission->daily_end_time >= $now->format('H:i:s'));
            });
        });

        // Return whether all permissions match
        return $matchingPermissions->count() === $permissions->count();
    }

    // Check if the user has permission through roles and designation
    public function hasPermissionThroughHierarchy($permissions)
    {
        return false;
    }

    // Check permissions using a custom hierarchy
    public function hasPermissionUsingHierarchy($permissions, $customHierarchy = null)
    {
        return false;
    }
    
    // Check permissions across specified related models
    public function hasPermissionAcross($relations, $permissions)
    {
        return false;
    }

    // Helper method to prepare permissions (for string, array, model, or collection)
    protected function preparePermissions($permissions)
    {
        $preparedPermissions = collect();

        // Ensure $permissions is an array
        $permissions = is_string($permissions) ? [$permissions] : $permissions;

        // Extract unique module names and actions from all permissions
        $moduleNames = collect();
        $actionNames = collect();

        foreach ($permissions as $permission) {
            // Split module and actions safely
            if (strpos($permission, ':') !== false) {
                list($moduleName, $actions) = explode(':', $permission);
                $actionNames = $actionNames->merge(explode(',', $actions)); // Collect action names
            } else {
                $moduleName = $permission;
                $actions = null; // No actions specified
            }

            $moduleNames->push($moduleName); // Collect module names
        }

        // Ensure moduleNames and actionNames contain only unique values
        $moduleNames = $moduleNames->unique();
        $actionNames = $actionNames->unique();

        // Fetch all required modules and actions in a single query
        $moduleCollection = Module::whereIn('name', $moduleNames->toArray())->get()->keyBy('name');
        $actionCollection = Action::whereIn('name', $actionNames->toArray())->get()->keyBy('name');

        // Process each permission string
        foreach ($permissions as $permission) {
            // Split module and actions safely
            if (strpos($permission, ':') !== false) {
                list($moduleName, $actions) = explode(':', $permission);
                $actionsArray = explode(',', $actions);
            } else {
                $moduleName = $permission;
                $actionsArray = []; // No actions specified
            }

            // Get the module
            $module = $moduleCollection->get($moduleName);

            if (!$module) {
                continue; // Skip if module doesn't exist
            }

            // Get the actions for the module
            foreach ($actionsArray as $actionName) {
                $action = $actionCollection->get($actionName);

                if ($action) {
                    // Push the module-action pair to the prepared permissions collection
                    $preparedPermissions->push((object)[
                        'module' => $module,
                        'action' => $action,
                    ]);
                }
            }

            // If there are no actions specified, push the module with action as null
            if (empty($actionsArray)) {
                $preparedPermissions->push((object)[
                    'module' => $module,
                    'action' => null,
                ]);
            }
        }

        return $preparedPermissions;
    }
}