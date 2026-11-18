<?php
namespace App\Http\Controllers\Concerns;

use Illuminate\Http\JsonResponse;

trait AjaxResponses
{
    protected function success(string $message, ?array $data = null): JsonResponse
    {
        return response()->json(['success'=>true,'message'=>$message] + ($data === null ? [] : ['data'=>$data]));
    }

    protected function conflict(string $message): JsonResponse
    {
        return response()->json(['success'=>false,'message'=>$message], 409);
    }
}
