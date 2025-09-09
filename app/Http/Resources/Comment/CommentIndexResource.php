<?php

namespace App\Http\Resources\Comment;


use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentIndexResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'body'      => $this->body,
            'user'      => new UserResource($this->whenLoaded('user')),
        ];
    }
}
