<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::all();

        return view('comments.index', ['comments', $comments]);
    }

    public function create()
    {
        return 'this has to return create form view';
    }

    public function store(Request $request)
    {
        Comment::create([
            'content' => $request['content'],
        ]);

        return redirect('/comments/list');
    }

    // delete functionality has to be implemented
}
