<?php

namespace App\Http\Controllers\Tests;

use App\Http\Controllers\ApiController;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class PermissionAssignmentController extends ApiController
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
    public function store(Request $request)
    {
        try {
            /** @var User $user */
            $user = User::find(1);

            // $user->assignPermission(['User:List,View,Add', 'Designation:List,Add', 'Role'])
            // ->validFrom('2024-10-02')
            // ->validTill('2024-10-31')
            // ->dailyStartTime('06:00')
            // ->dailyEndTime('22:00')
            // ->save();

            dd($user->hasAllPermissions('Role', 'User:List'));

            return $this->successResponse("Assigned successfully");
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
