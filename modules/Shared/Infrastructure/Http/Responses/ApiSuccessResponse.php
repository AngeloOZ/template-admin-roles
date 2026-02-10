<?php

namespace Modules\Shared\Infrastructure\Http\Responses;

use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Support\Responsable;

class ApiSuccessResponse implements Responsable
{
    /**
     * The "data" wrapper that should be applied.
     * @var string|null
     */
    public $wrapper = 'data';


    /**
     * ApiSuccessResponse constructor.
     *
     * @param int $status The HTTP status code for the response, defaults to 200 (OK).
     * @param mixed $message The success message to be included in the response.
     * @param mixed $data The data to be included in the response, wrapped under the specified $wrap.
     */

    public function __construct(
        private int $status = Response::HTTP_OK,
        private mixed $message,
        private mixed $data,
    ) {}

    /**
     * @param  $request
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function toResponse($request)
    {
        return new JsonResponse(
            data: $this->toArray(),
            status: $this->status,
        );
    }

    private function toArray(): array
    {
        return array_filter([
            'status' =>  $this->status,
            'message' => $this->message,
            $this->wrapper => $this->data
        ], fn($value) =>  $value !== []);
    }

    /**
     * Set the "data" wrapper that should be applied.
     *
     * @param string|null $wrap The "data" wrapper that should be applied.
     * @return $this
     */
    public function withWrapper($wrapper)
    {
        $this->wrapper = $wrapper;
        return $this;
    }
}
