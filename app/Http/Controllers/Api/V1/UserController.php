<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\ApiController;
use App\Http\Resources\Api\V1\Users\UserDetailResource;
use App\Http\Resources\Api\V1\Users\UserListResource;
use App\Models\User;
use App\QueryFilters\UserFilter;
use App\Traits\Paginatable;
use Exception;
use Illuminate\Http\Request;

class UserController extends ApiController
{
    use Paginatable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, UserFilter $filter)
    {
        try {
            $users = $this->applyDynamicPagination(User::filter($filter), $request, true);

            if ($users->isEmpty()) {
                return $this->notFoundResponse();
            }

            return $this->paginatedDataResponse($users, UserListResource::class);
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

        } catch (Exception $e) {
            return $this->internalErrorResponse($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        try {
            $user->load(['designation', 'roles']);
            return $this->dataResponse(UserDetailResource::make($user));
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
