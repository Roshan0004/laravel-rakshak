<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\ApiController;
use App\Http\Resources\Api\V1\Roles\RoleListResource;
use App\QueryFilters\RoleFilter;
use App\Traits\Paginatable;
use Exception;
use Illuminate\Http\Request;
use Roshp\LaravelRakshak\Models\Role;

class RoleController extends ApiController
{
    use Paginatable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, RoleFilter $filter)
    {
        try {
            $roles = $this->applyDynamicPagination(Role::filter($filter), $request, false);

            if ($roles->isEmpty()) {
                return $this->notFoundResponse();
            }

            return $this->paginatedDataResponse($roles, RoleListResource::class);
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
