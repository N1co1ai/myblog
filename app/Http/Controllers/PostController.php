<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
        ]);

        $request->user()->posts()->create($validated);

        return redirect()->route('welcome')->with('status', 'Post created!');
    }
}
