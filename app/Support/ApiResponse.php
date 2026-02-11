<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

final class ApiResponse
{
    public static function data(mixed $data, array $meta = [], int $status = 200, array $headers = []): JsonResponse
    {
        if ($data instanceof JsonResource) {
            $data = $data->resolve(request());
        }

        $payload = ['data' => $data];

        if (!empty($meta)) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status, $headers);
    }

    public static function created(mixed $data, array $meta = [], array $headers = []): JsonResponse
    {
        return self::data($data, $meta, 201, $headers);
    }

    public static function paginated(LengthAwarePaginator $paginator, mixed $data, array $meta = [], int $status = 200): JsonResponse
    {
        if ($data instanceof JsonResource) {
            $data = $data->resolve(request());
        }

        $pagination = [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ];

        $meta = array_merge(['pagination' => $pagination], $meta);

        return self::data($data, $meta, $status);
    }

    public static function message(string $message, int $status = 200, array $headers = []): JsonResponse
    {
        return response()->json(['message' => $message], $status, $headers);
    }

    public static function validation(string $message, array $errors, array $headers = []): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'errors'  => $errors,
        ], 422, $headers);
    }

    public static function unauthorized(string $message = 'Unauthenticated.'): JsonResponse
    {
        return self::message($message, 401);
    }

    public static function forbidden(string $message = 'Forbidden.'): JsonResponse
    {
        return self::message($message, 403);
    }

    public static function notFound(string $message = 'Not Found.'): JsonResponse
    {
        return self::message($message, 404);
    }
}
