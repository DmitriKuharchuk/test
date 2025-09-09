<?php

namespace App\Http\Resources\Post;



use App\Http\Resources\Comment\CommentIndexResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class PostShowResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'      => $this->id,
            'status'   => $this->status,
            'body'    => $this->body,
            'user'     => new UserResource($this->whenLoaded('user')),
            'comments'   => CommentIndexResource::collection($this->whenLoaded('comments')),
        ];
    }
}
