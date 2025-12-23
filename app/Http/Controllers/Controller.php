<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

abstract class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function jsonSuccess($data = null, string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function jsonError(string $message = 'Error', int $status = 422, $errors = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];
        if (!is_null($errors)) {
            $payload['errors'] = $errors;
        }
        return response()->json($payload, $status);
    }

    protected function redirectSuccess(string $route, string $message = 'Berhasil', array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('success', $message);
    }

    protected function redirectError(string $route, string $message = 'Gagal', array $params = []): RedirectResponse
    {
        return redirect()->route($route, $params)->with('error', $message);
    }
}
