<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $inputs = $request->validate([
            'note_id' => 'required|exists:notes,id',
            'user_id' => 'required|exists:users,id',
            'content' => 'required|string',
        ]);

        Comment::create($inputs);
        return response()->json([
            'message' => 'Comment created successfully',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $inputs = $request->validate([
            'content' => 'nullable|string',
        ]);

        $comment->update($inputs);
        return response()->json([
            'message' => 'Comment updated successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return response()->json([
            'message' => 'Comment deleted successfully',
        ], 200);
    }
}
