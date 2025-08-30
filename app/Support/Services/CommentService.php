<?php

namespace App\Support\Services;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use App\Support\Services\BaseService;
use App\Http\Resources\CommentResource;
use App\Http\Requests\AddCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Support\Repositories\PostRepository;
use App\Support\Repositories\CommentRepository;

class CommentService extends BaseService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly CommentRepository $commentRepository, private readonly PostRepository $postRepository)
    {
        //
    }

    public function addComment(AddCommentRequest $request, Post $post ):JsonResponse
    {
        $post=$this->postRepository->findById($post->id);

        if(!$post) {
            return $this->badRequestResponse('Post not found');
        }

        $data=[
            'content'=>$request->content,
            'user_id'=>$request->user()->id,
            'post_id'=>$post->id
        ];

        $comment=$this->commentRepository->create($data);
        $comment->load('user','post');
        $post->load('comments');

        $comment->refresh();

        return $this->successResponse('Comment added successfully',[
            'comment'=>new CommentResource($comment)
        ]);
    }

    public function editComment(UpdateCommentRequest $request, Comment $comment):JsonResponse
    {
        if($request->user()->id !== $comment->user_id) {
            return $this->badRequestResponse('You are not authorized to edit this comment');
        }

        $this->commentRepository->update($comment->id, [
            'content'=>$request->content
        ]);

        $comment->load('user','post');

        $comment->refresh();

        return $this->successResponse('Comment updated successfully',[
            'comment'=>new CommentResource($comment)
        ]);
    }

    public function deleteComment(Comment $coment):JsonResponse
    {
        if(request()->user()->id !== $coment->user_id) {
            return $this->badRequestResponse('You are not authorized to delete this comment');
        }

        $this->commentRepository->delete($coment->id);

        return $this->successResponse('Comment deleted successfully');
    }
}
