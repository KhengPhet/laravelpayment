<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::with(['category', 'tags'])->get();
        return view('admin.post.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.post.create', ['categories' => $categories, 'tags' => $tags]);
    }


    public function store(Request $request)
    {
        DB::transaction(function () use ($request) {
            $request->validate([
                'title' => 'required|max:255',
                'content' => 'required',
                'thumbnail' => 'required|mimes:jpg,jpeg,png|max:2048',
                'category_id' => 'required|exists:categories,id',
            ]);

            $fileName = time() . '_' . $request->thumbnail->getClientOriginalName();
            $filePath = $request->file('thumbnail')->storeAs('uploads', $fileName, 'public');

            $post = new Post();
            // $$post->user_id = auth()->user()->id;
            $post->title = $request->title;
            $post->content = $request->content;
            $post->thumbnail = $filePath;
            $post->category_id = $request->category_id;
            $post->save();

            $post->tags()->sync($request->tags);
            return redirect()->route('admin.post.index');
        });
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.post.edit', ['post' => $post, 'categories' => $categories, 'tags' => $tags]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'required|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);


        $post = Post::findOrFail($id);
        $post->user_id = auth()->user()->id;
        $post->title = $request->title;
        $post->content = $request->content;
        if ($request->hasFile('thumbnail')) {
            $fileName = time() . '_' . $request->thumbnail->getClientOriginalName();
            $filePath = $request->file('thumbnail')->storeAs('uploads', $fileName, 'public');
        }
        $post->thumbnail = $filePath;
        $post->category_id = $request->category_id;
        $post->save();

        $post->tags()->sync($request->tags);

        return redirect()->route('admin.post.index');
    }


    public function destroy(string $id)
    {
        //
    }
}
