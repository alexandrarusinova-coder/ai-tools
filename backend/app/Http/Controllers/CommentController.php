<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Tool;
use App\Services\AppCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Списък коментари за даден инструмент (публичен).
     */
    public function index(Tool $tool): JsonResponse
    {
        $comments = $tool->comments()
            ->with('user:id,name')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Добавяне на коментар (само логнати потребители).
     */
    public function store(Request $request, Tool $tool): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'nullable|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $body = isset($validated['body']) && trim($validated['body']) !== '' ? trim($validated['body']) : '';

        $comment = $tool->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $body,
            'rating' => $validated['rating'],
        ]);

        AppCache::clearForCommentsChange();

        $comment->load('user:id,name');

        return response()->json($comment, 201);
    }
}
