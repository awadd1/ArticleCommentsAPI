<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Jobs\CheckSpamJob;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Http\Resources\CommentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Enums\CommentStatus;

class CommentController extends Controller
{
    protected CommentRepositoryInterface $commentRepository;

    public function __construct(CommentRepositoryInterface $commentRepository)
    {
        $this->commentRepository = $commentRepository;
    }

    public function store(StoreCommentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['status'] = CommentStatus::PENDING->value;

        $comment = $this->commentRepository->create($data);

        // Dispatch the spam check job
        CheckSpamJob::dispatch($comment->id)->onQueue('spam-check');


        return response()->json([
            'message' => 'Comment posted successfully and is pending approval.',
            'comment' => new CommentResource($comment),
        ], 201);
    }
}