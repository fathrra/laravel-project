<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Category;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Daftar semua postingan (publik).
     */
    public function index()
    {
        $posts = Post::with('category')
            ->latest()
            ->paginate(6);

        return view('posts.index', compact('posts'));
    }

    /**
     * Detail artikel.
     */
    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    /**
     * Daftar postingan (admin).
     */
    public function adminIndex()
    {
        $posts = Post::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Form tambah postingan.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Simpan postingan baru.
     */
    public function store(PostRequest $request)
    {
        Post::create($request->validated());

        return redirect()
            ->route('admin.index')
            ->with('success', 'Postingan berhasil disimpan.');
    }

    /**
     * Form edit postingan.
     */
    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Perbarui postingan.
     */
    public function update(PostRequest $request, Post $post)
    {
        $post->update($request->validated());

        return redirect()
            ->route('admin.index')
            ->with('success', 'Postingan berhasil diperbarui.');
    }

    /**
     * Hapus postingan.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()
            ->route('admin.index')
            ->with('success', 'Postingan berhasil dihapus.');
    }
}
