<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StoreRoleAssignmentRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class RoleAssignmentController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleAssignmentRequest $request)
    {
        try {
            $userIds = $request->input('user_ids');
            $roles = $request->input('roles');
            $applySameTimeConstraints = $request->input('apply_same_time_constraints');
            
            // Check if time constraints are same for all roles
            if ($applySameTimeConstraints) {
                $validFrom = $request->input('valid_from');
                $validTill = $request->input('valid_till');
                $dailyStartTime = $request->input('daily_start_time');
                $dailyEndTime = $request->input('daily_end_time');
            } else {
                $roleTimeConstraints = $request->input('role_time_constraints', []);
            }

            $users = User::whereIn('id', $userIds)->get();

            foreach ($users as $user) {
                if ($applySameTimeConstraints) {
                    // Apply the same time constraints to all roles for the user
                    /** @var User $user */
                    $user->assignRole($roles)
                        ->validFrom($validFrom)
                        ->validTill($validTill)
                        ->dailyStartTime($dailyStartTime)
                        ->dailyEndTime($dailyEndTime)
                        ->save();
                } else {
                    // Apply individual time constraints per role
                    foreach ($roles as $index => $role) {
                        $constraints = $roleTimeConstraints[$index] ?? [];

                        /** @var User $user */
                        $user->assignRole($role)
                            ->validFrom($constraints['valid_from'] ?? null)
                            ->validTill($constraints['valid_till'] ?? null)
                            ->dailyStartTime($constraints['daily_start_time'] ?? null)
                            ->dailyEndTime($constraints['daily_end_time'] ?? null)
                            ->save();
                    }
                }
            }

            return $this->successResponse('Roles assigned successfully');
        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {

        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {

        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }
}
