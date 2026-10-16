<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    private function findPost(string $id, bool $isTrashed = false)
    {
        $post = $isTrashed ? Post::withTrashed()->find($id) : Post::find($id);

        if ($post == null) {
            abort(404, 'Post not found');
        }

        return $post;
    }

    public function addIndex()
    {

        return view('pages.add-post');
    }

    public function addPost(Request $request)
    {
        request()->validate([
            'title' => 'required',
            'body' => 'required',
            'author_name' => 'required',
        ]);

        $post = Post::create($request->all());

        return redirect()->back()->with('success', 'Post created successfully');
    }

    public function deletePost(string $id)
    {
        $post = $this->findPost($id);

        $post->delete();

        return redirect()->back()->with('success', 'Post deleted successfully');
    }

    public function restorePost(string $id)
    {
        $post = $this->findPost($id, true);

        if (!$post->trashed()) {
            return abort(404, 'Post is not deleted');
        }

        $post->restore();

        return redirect()->back();
    }

    public function forceDeletePost(string $id)
    {
        $post = $this->findPost($id, true);


        $post->forceDelete();

        return redirect()->back();
    }

    public function editIndex(string $id)
    {
        $post = $this->findPost($id);

        return view('pages.edit-post', compact('post'));
    }

    public function editPost(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
            'author_name' => 'required',
        ]);

        $post = $this->findPost($id);

        $post->title = $request->title;
        $post->body = $request->body;
        $post->author_name = $request->author_name;
        $post->save();

        return redirect()->route('dashboard');
    }

    public function getPost(string $id)
    {
        $post = $this->findPost($id, true);

        return response()->json($post);
    }
}
