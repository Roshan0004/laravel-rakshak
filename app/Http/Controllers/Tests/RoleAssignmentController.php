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
                    $assignRole = $user->assignRole($roles);
                    if ($validFrom) {
                        $assignRole->validFrom($validFrom);
                    }

                    if ($validTill) {
                        $assignRole->validTill($validTill);
                    }

                    if ($dailyStartTime) {
                        $assignRole->dailyStartTime($dailyStartTime);
                    }

                    if ($dailyEndTime) {
                        $assignRole->dailyEndTime($dailyEndTime);
                    }

                    $assignRole->save();
                } else {
                    // Apply individual time constraints per role
                    foreach ($roles as $index => $role) {
                        $constraints = $roleTimeConstraints[$index] ?? [];

                        /** @var User $user */
                        $assignRole = $user->assignRole($role);
                        if (array_key_exists('valid_from', $constraints)) {
                            $assignRole->validFrom($constraints['valid_from']);
                        }

                        if (array_key_exists('valid_till', $constraints)) {
                            $assignRole->validTill($constraints['valid_till']);
                        }

                        if (array_key_exists('daily_start_time', $constraints)) {
                            $assignRole->dailyStartTime($constraints['daily_start_time']);
                        }

                        if (array_key_exists('daily_end_time', $constraints)) {
                            $assignRole->dailyEndTime($constraints['daily_end_time']);
                        }

                        $assignRole->save();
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
