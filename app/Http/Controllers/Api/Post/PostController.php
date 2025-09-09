<?php

namespace App\Http\Controllers\Api\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostIndexResource;
use App\Http\Resources\Post\PostShowResource;
use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Services\Post\PostService;

class PostController extends Controller
{
    use AuthorizesRequests;
    public function __construct(protected PostService $service)
    {

    }

    public function index()
    {
        return PostIndexResource::collection($this->service->getAll());
    }

    public function getActivePost()
    {
        return PostIndexResource::collection($this->service->getActivePost());
    }

    public function store(PostRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['status'] = Post::ACTIVE;
        $post = $this->service->create($data);

        return new PostShowResource($post);
    }

    public function show(Post $post)
    {
        return new PostShowResource($this->service->getById($post->id));
    }

    public function update(PostRequest $request, Post $post)
    {
        $this->authorize('update', $post);
        $data = $request->validated();
        $this->service->update($data,$post->id);
        $post = $this->service->getById($post->id);
        return new PostShowResource($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('update', $post);
        $post->delete();

        return response()->json(
            [
                'message' => 'Post deleted successfully',
            ]
        );
    }
}
