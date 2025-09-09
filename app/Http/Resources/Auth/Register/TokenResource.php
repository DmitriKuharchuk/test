<?php

namespace App\Http\Resources\Auth\Register;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TokenResource extends JsonResource
{

    public function toArray(Request $request): array
    {
        return [
            'token' => $this->resource,
        ];
    }
}
