<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\AddCommentRequest;
use App\Support\Services\CommentService;
use App\Http\Requests\UpdateCommentRequest;

class CommentController extends Controller
{
    //
    public function __construct(private readonly CommentService $commentService)
    {
        //
    }
    
    public function addComment(AddCommentRequest $request, Post $post ):JsonResponse
    {
        return $this->commentService->addComment($request, $post);
    }

    public function editComment(UpdateCommentRequest $request, Comment $comment):JsonResponse
    {
        return $this->commentService->editComment($request, $comment);
    }

    public function deleteComment(Comment $coment):JsonResponse
    {
        return $this->commentService->deleteComment($coment);
    }
}
