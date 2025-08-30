<?php

namespace App\Support\Services;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\PostRequest;
use App\Http\Resources\TagResource;
use App\Http\Resources\PostResource;
use App\Support\Services\BaseService;
use App\Http\Resources\CommentResource;
use App\Http\Requests\UpdatePostRequest;
use App\Support\Repositories\TagRepository;
use App\Support\Repositories\PostRepository;
use App\Support\Repositories\CommentRepository;
use App\Http\Requests\AddCommentRequest;

class PostService extends BaseService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly PostRepository $postRepository, private readonly TagRepository $tagRepository,private readonly CommentRepository $commentRepository)
    {
        //
    }

    public function create(PostRequest $request): JsonResponse
    {
        $imagePath=[];
        if($request->hasFile('image')) {
            foreach ($request->file('image') as $file) {
                $imagePath[] = $file->store('images', 'public');
            }
        }

        $data = [
            'title' => $request->title,
            'content' => $request->content,
            'user_id' => $request->user()->id,
            'image'=>$imagePath
        ];

        $post = $this->postRepository->create($data);
        $tags=[];
        $tagsArray = explode(',', $request->tags);

        for($i=0; $i<count($tagsArray); $i++) {
            $tags[]=$this->tagRepository->create([
                'tag' => (string) $tagsArray[$i],
            ]);
        }

        $post->tags()->attach($tags);

        return $this->successResponse('Post created successfully',
        [
            'post'=> new PostResource($post),
            'tags' =>TagResource::collection($tags)
        ]);
    }

    public function publishPost(Request $request,  Post $post):JsonResponse
    {
        
        $post= $this->postRepository->findById($post->id);

        if(!$post) {
            return $this->badRequestResponse('Post not found');
        }

        $post->load('tags');

        $post->is_published = true;
        $post->save();

        return $this->successResponse('Post published successfully',
        [
            'post' => new PostResource($post)
        ]);
    }


    public function getAllPosts():JsonResponse
    {
        $posts=$this->postRepository->getAllPosts();

        return $this->successResponse('Posts retrieved',[
            'posts'=>PostResource::collection($posts),
        ]);

    }

    public function getSinglePost(Post $post): JsonResponse
    {
        $post = $this->postRepository->getSinglePost($post->id);
        
        if (!$post) {
            return $this->badRequestResponse('Post not found');
        }
        
        $post->load('comments');
        return $this->successResponse('Post retrieved successfully', [
            'post' => new PostResource($post),
        ]);
    }

    public function updatePost(UpdatePostRequest $request, Post $post):JsonResponse
    {

        $post = $this->postRepository->findById($post->id);

        if (!$post) {
            return $this->badRequestResponse('Post not found');
        }

        
        $data = [
            'title' => $request->title ?? $post->title,
            'content' => $request->content ?? $post->content,
        ];

        if($request->user()->id !== $post->user_id) {
            return $this->badRequestResponse('You are not authorized to update this post');
        }
        
        $this->postRepository->updatePost($post->id, $data);

        return $this->successResponse('Post updated successfully', [
            'post' => new PostResource($post->fresh()),
        ]);
    }

    public function deletePost(Request $request, Post $post):JsonResponse
    {
        
        $post = $this->postRepository->findById($post->id);

        if (!$post) {
            return $this->badRequestResponse('Post not found');
        }

        if($request->user()->id !== $post->user_id) {
            return $this->badRequestResponse('You are not authorized to delete this post');
        }

        $post->delete();

        return $this->successResponse('Post deleted successfully');
    }

    
}
