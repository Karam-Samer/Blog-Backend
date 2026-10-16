<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    private function findPost(string $id, bool $isTrashed = false)
    {
        $post = $isTrashed ? Post::withTrashed()->find($id) : Post::find($id);

        return $post;
    }

    public function getPosts(Request $request)
    {
        if ($request->withTrashed != null) {
            $posts = Post::withTrashed()->orderBy('id', 'desc')->paginate(10);
        } else {
            $posts = Post::orderBy('id', 'desc')->paginate(10);
        }

        if ($posts->currentPage() > $posts->lastPage()) {
            return response()->json(['message' => 'Page not found'], 404);
        }

        return response()->json($posts);
    }

    public function addPost(Request $request)
    {
        request()->validate([
            'title' => 'required',
            'body' => 'required',
            'author_name' => 'required',
        ]);

        $post = Post::create($request->all());



        return response()->json(['message' => 'Post created successfully']);
    }

    public function deletePost(string $id)
    {

        $post = $this->findPost($id);

        if ($post == null) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }

    public function restorePost(string $id)
    {
        $post = $this->findPost($id, true);

        if ($post == null) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        if (!$post->trashed()) {
            return response()->json(['message' => 'Post is not deleted'], 400);
        }

        $post->restore();

        return response()->json(['message' => 'Post restored successfully', 'post' => $post->fresh()]);
    }

    public function forceDeletePost(string $id)
    {
        $post = $this->findPost($id,true);

        if ($post == null) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->forceDelete();

        return response()->json(['message' => 'Post force deleted successfully']);
    }

    public function editPost(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'author_name' => 'required',
        ]);

        $post = $this->findPost($id);

        if ($post == null) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        $post->title = $request->title;
        $post->body = $request->body;
        $post->author_name = $request->author_name;
        $post->save();

        return response()->json($post->fresh());
    }

    public function getPost(string $id)
    {
        $post = $this->findPost($id, true);

        if ($post == null) {
            return response()->json(['message' => 'Post not found'], 404);
        }

        return response()->json($post);
    }
}
