<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Symfony\Component\HttpFoundation\Response;

class ErrorResource extends JsonResource
{
    private int $code;

    public function __construct(string $message, int $code = Response::HTTP_BAD_REQUEST)
    {
        parent::__construct($message);
        $this->code = $code;
        self::$wrap = null;
    }

    public function toArray(Request $request): array
    {
        return [
            'message' => $this->resource,
        ];
    }

    public function withResponse($request, $response): void
    {
        $response->setStatusCode($this->code);
    }
}
