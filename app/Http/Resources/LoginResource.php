<?php

namespace App\Http\Resources;

use App\Types\Token;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    public function __construct(Token $token)
    {
        parent::__construct($token);
        self::$wrap = 'data';
    }

    public function toArray(Request $request): array
    {
        return [
            'token' => $this->resource,
        ];
    }
}
