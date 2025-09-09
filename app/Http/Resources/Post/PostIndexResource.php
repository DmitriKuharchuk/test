<?php

namespace App\Http\Resources\Post;

use App\Http\Resources\Comment\CommentShowResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class PostIndexResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'body'      => $this->body,
            'status'    => $this->status,
            'comments'  => CommentShowResource::collection($this->whenLoaded('comments')),
            'user'      => new UserResource($this->whenLoaded('user')),
        ];
    }
}
