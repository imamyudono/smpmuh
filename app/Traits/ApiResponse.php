<?php

namespace App\Traits;

trait ApiResponse
{
    protected function success($data = null, string $message = 'Success', int $code = 200, array $meta = [])
    {
        $response = ['success' => true, 'message' => $message, 'data' => $data];
        if (!empty($meta)) {
            $response['meta'] = $meta;
        }
        return response()->json($response, $code);
    }

    protected function created($data = null, string $message = 'Created successfully')
    {
        return $this->success($data, $message, 201);
    }

    protected function error(string $message = 'Error', int $code = 400, $errors = null)
    {
        $response = ['success' => false, 'message' => $message];
        if ($errors) {
            $response['errors'] = $errors;
        }
        return response()->json($response, $code);
    }

    protected function notFound(string $message = 'Resource not found')
    {
        return $this->error($message, 404);
    }

    protected function forbidden(string $message = 'Forbidden')
    {
        return $this->error($message, 403);
    }

    protected function paginatedResponse($paginator, string $message = 'Success')
    {
        return $this->success($paginator->items(), $message, 200, [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ]);
    }
}
