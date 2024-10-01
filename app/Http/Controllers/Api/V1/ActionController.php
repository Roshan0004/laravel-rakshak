<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\ApiController;
use App\Http\Resources\Api\V1\Actions\ActionListResource;
use App\QueryFilters\ActionFilter;
use App\Traits\Paginatable;
use Exception;
use Illuminate\Http\Request;
use Roshp\LaravelRakshak\Models\Action;

class ActionController extends ApiController
{
    use Paginatable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ActionFilter $filter)
    {
        try {
            $actions = $this->applyDynamicPagination(Action::filter($filter), $request, false);

            if ($actions->isEmpty()) {
                return $this->notFoundResponse();
            }

            return $this->paginatedDataResponse($actions, ActionListResource::class);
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
    public function show(Action $action)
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
