<?php

namespace App\Http\Controllers;

use App\Models\Post;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'desc' => 'required|string',
            'postImg' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2028',
        ]);

        $postImg = null;

        if ($request->hasFile('postImg')) {
            $file = $request->file('postImg');
            $postImg = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('images/posts'), $postImg);
        }

        $posted = Post::create([
            'id_user' => Auth::user()->id,
            'desc' => $request->desc,
            'postImg' => $postImg,
        ]);

        if ($posted) {
            return back()->with('success', 'Successfully created a new post.');
        } else {
            return back()->with('error', 'Failed to create a new post.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
