<?php

namespace App\Http\Controllers;

use App\Models\Comments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentsController extends Controller
{
    public function store(Request $request)
    {
        $rules = ['content' => 'required|string'];

        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'nullable|email|max:255';
        }

        $data = $request->validate($rules);

        $comment = new Comments();
        $comment->content = $data['content'];
        $comment->post_id = $request->post_id;

        if (Auth::check()) {
            $comment->user_id = Auth::id();
        } else {
            $comment->name = $data['name'];
            $comment->email = $data['email'] ?? null;
        }

        $comment->save();

        return back()->with('success', 'Comentario publicado correctamente');
    }
}
