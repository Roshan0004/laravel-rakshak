<?php

namespace App\Traits;

use Exception;
use Illuminate\Support\Facades\Log;
use Throwable;

trait APIResponse {
    use Paginatable;

    protected $statusCode = 200;

    public function createdResponse($message = 'Record created successfully!', $data = [], $headers = [])
    {
        $responseData = [
            'code' => 201,
            'message' => $message,
        ];

        if (!empty($data)) {
            $responseData += [
                'data' => $data,
            ];
        }

        return $this->setStatusCode(201)->apiResponse($responseData, $headers);
    }

    public function successResponse($message = 'Ok', $data = [], $headers = []) 
    {
        $responseData = [
            'code' => 200,
            'message' => $message,
        ];

        if (!empty($data)) {
            $responseData += [
                'data' => $data,
            ];
        }

        return $this->setStatusCode(200)->apiResponse($responseData, $headers);
    }

    public function notFoundResponse($message = 'Record not found!', $headers = [])
    {
        return $this->setStatusCode(404)->apiResponse([
            'code' => 404,
            'message' => $message,
        ], $headers);
    }

    public function dataResponse($data, $headers = [])
    {
        return $this->setStatusCode(200)->apiResponse([
            'code' => 200,
            'data' => $data,
        ], $headers);
    }

    public function paginatedDataResponse($data, ?string $resource = null, $headers = []) 
    {
        $pagination = $this->generatePagination($data);

        // If a resource class is provided, transform the data using the resource
        if ($resource) {
            $data = $resource::collection($data);
        }

        return $this->setStatusCode(200)->apiResponse([
            'code' => 200,
            'data' => $data,
            ...$pagination
        ], $headers);
    }

    public function unauthorizedResponse($message = "Unauthorized!", $headers = [])
    {
        return $this->setStatusCode(403)->apiResponse([
            'code' => 403,
            'message' => $message
        ], $headers);
    }

    public function unauthenticatedResponse($message = 'Unauthenticated!', $headers = [])
    {
        return $this->setStatusCode(401)->apiResponse([
            'code' => 401,
            'message' => $message,
        ], $headers);
    }

    public function errorResponse($message = 'Bad Request!', $code = 400, $data = [], $headers = [])
    {
        $responseData = [
            'code' => $code,
            'message' => $message,
        ];

        if (!empty($data)) {
            $responseData += [
                'data' => $data,
            ];
        }

        return $this->setStatusCode($code)->apiResponse($responseData, $headers);
    }

    public function internalErrorResponse(?Throwable $error = null, $message = "Internal Error")
    {
        $errorMessage = $message;

        // Log the error if provided
        if ($error !== null) {
            if ($error instanceof Throwable) {
                // If $error is an Exception object, get the exception message and stack trace
                $errorMessage .= ": \n".$error->getMessage()."\n".$error->getTraceAsString();
            } else {
                // If $error is a string, simply append it to the error message
                $errorMessage .= ": \n".$error;
            }
            // Log the error
            Log::error($errorMessage);
        } else {
            // Log the message
            Log::error($message);
        }

        // Return the error response
        return $this->errorResponse($message, 500);
    }

    public function apiResponse($data, $headers = [])
    {
        return response()->json($data, $this->getStatusCode(), $headers);
    }

    public function setStatusCode($code = 200) {
        $this->statusCode = $code;
        return $this;
    }

    public function getStatusCode()
    {
        return $this->statusCode;
    }
}