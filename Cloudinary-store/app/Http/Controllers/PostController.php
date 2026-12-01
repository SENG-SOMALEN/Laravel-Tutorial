<?php

namespace App\Http\Controllers;

use App\Models\Post;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->paginate(3);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|min:3',
            'command' => 'required|string|max:255',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $imageUrl = null;
        $publicId = null;

        if ($request->hasFile('image')) {
            $upload = Cloudinary::upload(
                $request->file('image')->getRealPath(), [
                    'folder' => 'post_store'
                ]
            );
            $imageUrl = $upload->getSecurePath();
            $publicId = $upload->getPublicId();
        }

        Post::create([
            'title'           => $request->title,
            'command'         => $request->command,
            'image_url'       => $imageUrl,
            'image_public_id' => $publicId
        ]);

        return redirect()->route('posts.index')->with('success', 'Insert Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $post = Post::findOrFail($id);

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'title'   => 'required|string|min:3',
            'command' => 'required|string|max:255',
            'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $dataToUpdate = [
            'title'   => $request->title,
            'command' => $request->command,
        ];

        if ($request->hasFile('image')) {

            if ($post->image_public_id) {
                Cloudinary::destroy($post->image_public_id);
            }

            $upload = Cloudinary::uploadApi()->upload(
                $request->file('image')->getRealPath(),
                ['folder' => 'post_update']
            );

            $dataToUpdate['image_url'] = $upload['secure_url'];
            $dataToUpdate['image_public_id'] = $upload['public_id'];
        }

        $post->update($dataToUpdate);

        return redirect()->route('posts.index')->with('success', 'Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);

        if ($post->image_public_id) {
            Cloudinary::destroy($post->image_public_id);
        }

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Delete Successfully');
    }
}