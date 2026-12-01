<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // GET /posts — list all posts
    // Hints: fetch all posts with their user, newest first, return as JSON
    // Express equivalent: Post.find().populate('user').sort({ createdAt: -1 })
    public function index()
    {
        $posts = Post::with('user')->latest()->get();

        return response()->json($posts);
    }

    // GET /posts/{id} — show a single post
    // Hints: find by id (404 if missing), include user, return as JSON
    // Express equivalent: Post.findById(id).populate('user')
    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);

        return response()->json($post);
    }

    // POST /posts — create a new post
    // Hints: validate title (required) & body (required), create post for the
    //        authenticated user, return JSON with 201 status
    // Express equivalent: new Post({ ...req.body, user: req.user._id }).save()
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'body' => 'required|string',
        ]);

        $post = Post::create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'user_id' => Auth::id(),
        ]);

        return response()->json($post, 201);
    }

    // PUT /posts/{id} — update a post
    // Hints: find the post, check ownership (403 if not owner), validate fields
    //        (only if present), update and return JSON
    // Express equivalent: Post.findByIdAndUpdate(id, req.body, { new: true })
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if (Auth::id() !== $post->user_id && ! Auth::user()?->is_admin) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:100',
            'body' => 'sometimes|string',
        ]);

        $post->update($validated);

        return response()->json($post);
    }

    // DELETE /posts/{id} — delete a post
    // Hints: find the post, check ownership (403 if not owner), delete it,
    //        return a success message as JSON
    // Express equivalent: Post.findByIdAndDelete(id)
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if (Auth::id() !== $post->user_id && ! Auth::user()?->is_admin) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted']);
    }
}
