<?php

namespace App\Http\Controllers\Api\Comment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CommentRequest;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostIndexResource;
use App\Http\Resources\Post\PostShowResource;
use App\Http\Services\Comment\CommentService;
use App\Http\Services\Post\PostService;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function __construct(protected CommentService $service, protected PostService $postService)
    {

    }

    public function store(CommentRequest $request,Post $post)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();
        $data['post_id'] = $post->id;
        $this->service->create($data);
        $post = $this->postService->getById($post->id);

        return new PostShowResource($post);
    }


    public function update(CommentRequest $request, Post $post,Comment $comment)
    {
        $this->authorize('update', $post);
        $data = $request->validated();
        $this->service->update($data,$comment->id);
        $post = $this->postService->getById($post->id);
        return new PostShowResource($post);
    }

    public function destroy(Post $post,Comment $comment)
    {
        $this->authorize('update', $post);
        $comment->delete();

        return response()->json(
            [
                'message' => 'Post deleted successfully',
            ]
        );
    }
}
