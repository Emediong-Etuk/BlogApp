<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\PostRequest;
use App\Http\Controllers\Controller;
use App\Support\Services\PostService;
use App\Http\Requests\AddCommentRequest;
use App\Http\Requests\SearchPostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Support\Services\SearchPostService;

class PostController extends Controller
{
    //
    public function __construct(private readonly PostService $postService, private readonly SearchPostService $searchPostService)
    {
        //

    }

    public function create(PostRequest $request): JsonResponse
    {
        return $this->postService->create($request);
    }
    
    public function publishPost(Request $request, Post $post): JsonResponse
    {
        return $this->postService->publishPost($request, $post);
    }

    public function getAllPosts(): JsonResponse
    {
        return $this->postService->getAllPosts();
    }

    public function getSinglePost(Post $post): JsonResponse
    {
        return $this->postService->getSinglePost($post);
    }

    public function updatePost(UpdatePostRequest $request, Post $post): JsonResponse
    {
        return $this->postService->updatePost($request, $post);
    }

    public function deletePost(Request $request, Post $post): JsonResponse
    {
        return $this->postService->deletePost($request, $post);
    }

    public function searchPosts(SearchPostRequest $request): JsonResponse
    {
        return $this->searchPostService->search($request);
    }


}
