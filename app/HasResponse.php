<?php

namespace App;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

trait HasResponse
{
    //
    public function successResponse(string $message = '', array $data = []): JsonResponse
    {
        return response()->json(
            [
                'status' => 'success',
                'message' => $message,
                'data' => $data
            ],
            Response::HTTP_OK


        );
    }

    public function badRequestResponse(string $message = ''): JsonResponse
    {
        return response()->json(
            [
                'status' => 'error',
                'message' => $message
            ],
            Response::HTTP_BAD_REQUEST
        );
    }
}
