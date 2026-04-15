<?php

namespace App;

trait ApiResponse
{
    protected function successResponse($data = null, $message = 'success', $code = 200)
    {
        return response()->json([
            'success'   => true,
            'message'   => $message,
            'data'      => $data,
            'error'     => null,
        ], $code);
    }

    protected function errorResponse($message, $code = 400)
    {
        return response()->json([
            'success'   => false,
            'message'   => $message,
            'errors'    => (object)[],
        ], $code);
    }
}
