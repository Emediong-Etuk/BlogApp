<?php

namespace App\Support\Services;

use App\Http\Resources\PostResource;
use App\Http\Requests\SearchPostRequest;
use App\Support\Repositories\PostRepository;
use Illuminate\Http\JsonResponse;

class SearchPostService extends BaseService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly PostRepository $postRepository)
    {
        //
    }

    public function search(SearchPostRequest $request): JsonResponse
    {
        $data=explode(',', $request->get('query'));

        for($i=0; $i<count($data); $i++) {
            $post= $this->postRepository->findPost($data[$i]);
        }

        if($post->isEmpty()) {
            return $this->badRequestResponse('No post found');
        }

        return $this->successResponse('Post found successfully', [
            'posts'=> PostResource::collection($post)
        ]);
    }
}
