<?php

namespace Modules\Shared\Infrastructure\Http\Responses;

use Throwable;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Support\Responsable;

class ApiErrorResponse implements Responsable
{

    /**
     * ApiErrorResponse constructor.
     *
     * @param int $status The HTTP status code for the error response. Defaults to 500 (Internal Server Error).
     * @param string $message A short message describing the error.
     * @param mixed $description An optional detailed description of the error.
     * @param Throwable|null $exception An optional exception object providing additional error details, useful for debugging.
     */

    public function __construct(
        private int $status = Response::HTTP_INTERNAL_SERVER_ERROR,
        private string $message,
        private mixed $description = null,
        private ?Throwable $exception = null,
    ) {}

    
    /**
     * Converts the object to an HTTP response.
     *
     * @param $request
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function toResponse($request)
    {
        return new JsonResponse(
            data: $this->toArray(),
            status: $this->status ?: 500,
        );
    }
    
    /**
     * Converts the object to an associative array.
     *
     * The array will contain, at minimum, the error status and a short message describing the error.
     * If the error has a detailed description, it will be included in the array as well.
     * If the app is in debug mode and an exception object is provided, the array will also include
     * the exception's message, file, line number, and trace.
     *
     * @return array
     */
    private function toArray(): array
    {
        $response = [
            'status' => $this->status ?: 500,
            'message' => $this->message,
        ];

        if (isset($this->description)) {
            $response['description'] = $this->description;
        }

        if (!is_null($this->exception) && config('app.debug')) {
            $response['errors'] = [
                'message' => $this->exception->getMessage(),
                'file' => $this->exception->getFile(),
                'line' => $this->exception->getLine(),
                'trace' => $this->exception->getTraceAsString()
            ];
        }

        return  $response;
    }
}
