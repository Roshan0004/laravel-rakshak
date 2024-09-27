<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\ApiController;
use App\Http\Resources\Api\V1\Designations\DesignationListResource;
use App\Models\Designation;
use App\QueryFilters\DesignationFilter;
use App\Traits\Paginatable;
use Exception;
use Illuminate\Http\Request;

class DesignationController extends ApiController
{
    use Paginatable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, DesignationFilter $filter)
    {
        try {
            $designations = $this->applyDynamicPagination(Designation::filter($filter), $request, false);

            if ($designations->isEmpty()) {
                return $this->notFoundResponse();
            }

            return $this->paginatedDataResponse($designations, DesignationListResource::class);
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
